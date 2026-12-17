<?php

namespace App\Services;

use App\Models\AdmissionEnquiry;
use App\Models\AdmissionEnquiryActivity;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class AdmissionEnquiryService
{
    /** @param array{parent_name: string, phone: string, email: string, intended_grade: string, boarding_preference: string, message: string} $data */
    public function receive(string $nonce, array $data): AdmissionEnquiry
    {
        $fingerprint = hash_hmac('sha256', json_encode($data, JSON_THROW_ON_ERROR), (string) config('app.key'));

        return DB::transaction(function () use ($nonce, $data, $fingerprint): AdmissionEnquiry {
            $enquiry = AdmissionEnquiry::query()->firstOrCreate(['submission_uuid' => $nonce], [
                ...$data, 'fingerprint' => $fingerprint, 'status' => 'new',
                'reference' => 'KSE-'.now()->timezone('Africa/Lagos')->format('ymd').'-'.Str::upper(Str::random(10)),
            ]);
            abort_unless(hash_equals($enquiry->fingerprint, $fingerprint), 409, 'This form was already submitted with different details. Start a new enquiry.');
            if ($enquiry->wasRecentlyCreated) {
                $enquiry->notifications()->create(['channel' => 'email', 'recipient' => config('admissions.notification_email')]);
                $manual = config('admissions.whatsapp.mode') === 'click_to_chat';
                $parts = $manual ? ['manual'] : app(AdmissionEnquiryWhatsApp::class)->parts($enquiry);
                foreach (config('admissions.whatsapp_numbers') as $number) {
                    foreach (array_keys($parts) as $index) {
                        $enquiry->notifications()->create(['channel' => 'whatsapp', 'recipient' => $number,
                            'part_index' => $index + 1, 'part_count' => count($parts),
                            'status' => $manual ? 'manual_required' : (app(AdmissionEnquiryDelivery::class)->whatsappConfigured() ? 'pending' : 'unconfigured')]);
                    }
                }
                $enquiry->activities()->create(['event' => 'received', 'to_status' => 'new']);
            }

            return $enquiry;
        }, attempts: 3);
    }

    public function transition(AdmissionEnquiry $enquiry, User $actor, string $status, ?string $note): void
    {
        DB::transaction(function () use ($enquiry, $actor, $status, $note): void {
            $record = AdmissionEnquiry::query()->lockForUpdate()->findOrFail($enquiry->id);
            AdmissionEnquiryActivity::query()->create(['enquiry_id' => $record->id, 'actor_user_id' => $actor->id,
                'event' => 'status_updated', 'from_status' => $record->status, 'to_status' => $status, 'note' => $note]);
            $record->update(['status' => $status]);
        });
    }
}
