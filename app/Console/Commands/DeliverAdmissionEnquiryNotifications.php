<?php

namespace App\Console\Commands;

use App\Models\AdmissionEnquiryNotification;
use App\Services\AdmissionEnquiryDelivery;
use Illuminate\Console\Command;

class DeliverAdmissionEnquiryNotifications extends Command
{
    protected $signature = 'admissions:deliver-notifications {--limit=10}';

    protected $description = 'Retry a bounded batch of durable admission-enquiry notifications';

    public function handle(AdmissionEnquiryDelivery $delivery): int
    {
        if (! config('admissions.enabled')) {
            $this->info('Admission enquiries are disabled.');

            return self::SUCCESS;
        }
        $rows = AdmissionEnquiryNotification::query()->where('attempts', '<', 5)
            ->whereIn('status', ['pending', 'failed', 'processing'])
            ->where(fn ($query) => $query->whereNull('available_at')->orWhere('available_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('leased_until')->orWhere('leased_until', '<=', now()))
            ->orderBy('id')->limit(max(1, min(50, (int) $this->option('limit'))))->get();
        foreach ($rows as $row) {
            $delivery->deliver($row);
        }
        $this->info('Processed '.$rows->count().' notification records. Acceptance is not an inbox delivery receipt.');

        return self::SUCCESS;
    }
}
