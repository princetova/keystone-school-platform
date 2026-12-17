<?php

namespace App\Services;

use App\Mail\AdmissionEnquiryReceived;
use App\Models\AdmissionEnquiry;
use App\Models\AdmissionEnquiryNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;
use Throwable;

class AdmissionEnquiryDelivery
{
    public function whatsappConfigured(): bool
    {
        return config('admissions.whatsapp.mode') === 'cloud_api'
            && (bool) config('admissions.whatsapp.enabled')
            && filled(config('admissions.whatsapp.access_token'))
            && preg_match('/^[0-9]+$/D', (string) config('admissions.whatsapp.phone_number_id')) === 1
            && preg_match('/^v[0-9]+\.0$/D', (string) config('admissions.whatsapp.graph_version')) === 1
            && preg_match('/^[a-z0-9_]+$/D', (string) config('admissions.whatsapp.template')) === 1;
    }

    public function forEnquiry(AdmissionEnquiry $enquiry): void
    {
        foreach ($enquiry->notifications()->orderBy('id')->get() as $notification) {
            try {
                $this->deliver($notification);
            } catch (Throwable $exception) {
                // The enquiry and its outbox already exist. Never undo receipt
                // or expose mail/API exceptions containing private configuration.
                Log::warning('Admission notification deferred', ['notification_id' => $notification->id, 'exception_class' => $exception::class]);
            }
        }
    }

    public function deliver(AdmissionEnquiryNotification $notification): void
    {
        $claim = DB::transaction(function () use ($notification): ?AdmissionEnquiryNotification {
            $row = AdmissionEnquiryNotification::query()->lockForUpdate()->findOrFail($notification->id);
            if ($row->status === 'accepted' || $row->attempts >= 5 || ($row->leased_until?->isFuture() ?? false) || ($row->available_at?->isFuture() ?? false)) {
                return null;
            }
            if ($row->channel === 'whatsapp' && config('admissions.whatsapp.mode') === 'click_to_chat') {
                $row->update(['status' => 'manual_required', 'leased_until' => null, 'last_error' => 'The parent must press Send in WhatsApp. Delivery is not tracked by click-to-chat.']);

                return null;
            }
            if ($row->channel === 'whatsapp' && ! $this->whatsappConfigured()) {
                $row->update(['status' => 'unconfigured', 'last_error' => 'Official WhatsApp Business Platform configuration is required.']);

                return null;
            }
            $row->update(['status' => 'processing', 'attempts' => $row->attempts + 1, 'leased_until' => now()->addMinutes(2)]);

            return $row;
        });
        if ($claim === null) {
            return;
        }

        try {
            $enquiry = $claim->enquiry()->firstOrFail();
            if ($claim->channel === 'email') {
                $transport = config('mail.mailers.'.config('mail.default').'.transport');
                if (app()->environment('production', 'staging') && ! in_array($transport, ['smtp', 'sendmail', 'mailgun', 'ses', 'ses-v2', 'postmark', 'resend'], true)) {
                    throw new RuntimeException('A real mail transport is required.');
                }
                $sent = Mail::to($claim->recipient)->send(new AdmissionEnquiryReceived($enquiry));
                if ($sent === null) {
                    throw new RuntimeException('The transport did not acknowledge this message.');
                }
                $providerId = $sent->getMessageId();
            } elseif ($claim->channel === 'whatsapp') {
                $response = Http::withToken((string) config('admissions.whatsapp.access_token'))
                    ->acceptJson()->connectTimeout(4)->timeout(10)
                    ->post('https://graph.facebook.com/'.config('admissions.whatsapp.graph_version').'/'.config('admissions.whatsapp.phone_number_id').'/messages', [
                        'messaging_product' => 'whatsapp',
                        'to' => $claim->recipient,
                        'type' => 'template',
                        'template' => [
                            'name' => config('admissions.whatsapp.template'),
                            'language' => ['code' => config('admissions.whatsapp.language')],
                            'components' => [['type' => 'body', 'parameters' => app(AdmissionEnquiryWhatsApp::class)->parameters($enquiry, $claim->part_index, $claim->part_count)]],
                        ],
                    ]);
                $providerId = data_get($response->json(), 'messages.0.id');
                if (! $response->successful() || ! is_string($providerId) || $providerId === '') {
                    throw new RuntimeException('The messaging provider did not acknowledge this message.');
                }
            } else {
                throw new RuntimeException('Unsupported notification channel.');
            }
            AdmissionEnquiryNotification::query()->whereKey($claim->id)->where('attempts', $claim->attempts)
                ->update(['status' => 'accepted', 'accepted_at' => now(), 'provider_id' => mb_substr($providerId, 0, 255), 'leased_until' => null, 'last_error' => null]);
        } catch (Throwable $exception) {
            AdmissionEnquiryNotification::query()->whereKey($claim->id)->where('attempts', $claim->attempts)
                ->update(['status' => 'failed', 'leased_until' => null, 'available_at' => now()->addMinutes(min(60, 2 ** $claim->attempts)), 'last_error' => 'Delivery was not acknowledged. A retry is available.']);
            Log::warning('Admission notification delivery failed', ['notification_id' => $claim->id, 'exception_class' => $exception::class]);
        }
    }
}
