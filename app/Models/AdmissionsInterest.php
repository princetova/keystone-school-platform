<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * A preliminary expression of interest, NOT a completed school admission application.
 * Final admission forms and decisions require separate approved requirements.
 *
 * @property int $id
 * @property int $admissions_applicant_profile_id
 * @property string|null $programme_interest
 * @property string|null $message
 * @property string $status
 * @property CarbonInterface|null $submitted_at
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
class AdmissionsInterest extends Model
{
    protected $fillable = [
        'admissions_applicant_profile_id',
        'programme_interest',
        'message',
        'status',
        'submitted_at',
    ];

    protected function casts(): array
    {
        return ['submitted_at' => 'datetime'];
    }

    /** @return BelongsTo<AdmissionsApplicantProfile, $this> */
    public function applicantProfile(): BelongsTo
    {
        return $this->belongsTo(AdmissionsApplicantProfile::class, 'admissions_applicant_profile_id');
    }
}
