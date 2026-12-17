<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $enquiry_id
 * @property string $channel
 * @property string $recipient
 * @property string $status
 * @property int $attempts
 * @property int $part_index
 * @property int $part_count
 * @property CarbonInterface|null $available_at
 * @property CarbonInterface|null $leased_until
 * @property CarbonInterface|null $accepted_at
 * @property string|null $provider_id
 * @property string|null $last_error
 */
class AdmissionEnquiryNotification extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['available_at' => 'datetime', 'leased_until' => 'datetime', 'accepted_at' => 'datetime', 'attempts' => 'integer', 'part_index' => 'integer', 'part_count' => 'integer'];
    }

    /** @return BelongsTo<AdmissionEnquiry, $this> */
    public function enquiry(): BelongsTo
    {
        return $this->belongsTo(AdmissionEnquiry::class, 'enquiry_id');
    }
}
