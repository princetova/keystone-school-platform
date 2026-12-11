<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AnnouncementVersion extends Model
{
    public $timestamps = false;

    protected $fillable = ['announcement_id', 'version_number', 'created_by_user_id', 'snapshot', 'created_at'];

    /** @return BelongsTo<Announcement, $this> */
    public function announcement(): BelongsTo
    {
        return $this->belongsTo(Announcement::class);
    }

    protected function casts(): array
    {
        return ['version_number' => 'integer', 'snapshot' => 'array', 'created_at' => 'immutable_datetime'];
    }
}
