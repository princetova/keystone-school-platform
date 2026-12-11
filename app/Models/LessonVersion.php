<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** @property array<string, string> $content */
class LessonVersion extends Model
{
    public const STATE_DRAFT = 'draft';

    public const STATE_SUBMITTED = 'submitted';

    public const STATE_UNDER_REVIEW = 'under_review';

    public const STATE_APPROVED = 'approved';

    public const STATE_PUBLISHED = 'published';

    public const STATE_RETURNED = 'returned';

    protected $fillable = ['lesson_id', 'version_number', 'created_by_user_id', 'content', 'state', 'review_feedback', 'reviewed_by_user_id', 'reviewed_at', 'published_by_user_id', 'published_at'];

    protected function casts(): array
    {
        return ['content' => 'array', 'reviewed_at' => 'immutable_datetime', 'published_at' => 'immutable_datetime'];
    }

    /** @return BelongsTo<Lesson, $this> */
    public function lesson(): BelongsTo
    {
        return $this->belongsTo(Lesson::class);
    }

    /** @return HasMany<LessonResource, $this> */
    public function resources(): HasMany
    {
        return $this->hasMany(LessonResource::class);
    }
}
