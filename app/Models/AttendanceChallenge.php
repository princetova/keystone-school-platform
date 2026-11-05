<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @property string $id
 * @property int $teacher_record_id
 * @property int $attendance_workday_id
 * @property string $nonce_hash
 * @property CarbonInterface $expires_at
 * @property CarbonInterface|null $used_at
 * @property string|null $request_ip
 * @property CarbonInterface $created_at
 */
class AttendanceChallenge extends Model
{
    use HasUuids;

    public $incrementing = false;

    public $timestamps = false;

    protected $keyType = 'string';

    protected $fillable = ['teacher_record_id', 'attendance_workday_id', 'nonce_hash', 'expires_at', 'used_at', 'request_ip', 'created_at'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['expires_at' => 'immutable_datetime', 'used_at' => 'immutable_datetime', 'created_at' => 'immutable_datetime'];
    }
}
