<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $attendance_reporting_point_id
 * @property string $name
 * @property string $method
 * @property string $public_key
 * @property string $fingerprint
 * @property string $status
 * @property CarbonInterface|null $last_rotated_at
 * @property-read AttendanceReportingPoint $reportingPoint
 */
class AttendanceVerifier extends Model
{
    protected $fillable = ['attendance_reporting_point_id', 'name', 'method', 'public_key', 'fingerprint', 'status', 'last_rotated_at', 'created_by_user_id'];

    /** @return BelongsTo<AttendanceReportingPoint, $this> */
    public function reportingPoint(): BelongsTo
    {
        return $this->belongsTo(AttendanceReportingPoint::class, 'attendance_reporting_point_id');
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['last_rotated_at' => 'immutable_datetime'];
    }
}
