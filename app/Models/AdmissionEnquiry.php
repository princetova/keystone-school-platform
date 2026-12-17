<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property int $id
 * @property string $reference
 * @property string $submission_uuid
 * @property string $fingerprint
 * @property string $parent_name
 * @property string $phone
 * @property string $email
 * @property string $intended_grade
 * @property string $boarding_preference
 * @property string $message
 * @property string $status
 * @property CarbonInterface $created_at
 * @property CarbonInterface $updated_at
 */
class AdmissionEnquiry extends Model
{
    public const STATUSES = ['new', 'contacted', 'follow_up_required', 'resolved'];

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['parent_name' => 'encrypted', 'phone' => 'encrypted', 'email' => 'encrypted', 'message' => 'encrypted'];
    }

    /** @return HasMany<AdmissionEnquiryNotification, $this> */
    public function notifications(): HasMany
    {
        return $this->hasMany(AdmissionEnquiryNotification::class, 'enquiry_id');
    }

    /** @return HasMany<AdmissionEnquiryActivity, $this> */
    public function activities(): HasMany
    {
        return $this->hasMany(AdmissionEnquiryActivity::class, 'enquiry_id');
    }
}
