<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $archived_at
 * @property LibraryReadingProgress|null $student_progress
 * @property bool $on_bookshelf
 */
class LibraryBook extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_REVIEW = 'review';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    protected $fillable = [
        'slug', 'title', 'author', 'category', 'reading_level', 'subject', 'description', 'status',
        'cover_path', 'cover_original_name', 'cover_mime_type', 'cover_size_bytes',
        'created_by_user_id', 'updated_by_user_id', 'reviewed_by_user_id', 'published_by_user_id',
        'published_at', 'archived_at',
    ];

    /** @return HasMany<LibraryChapter, $this> */
    public function chapters(): HasMany
    {
        return $this->hasMany(LibraryChapter::class)->orderBy('chapter_number');
    }

    /** @return HasMany<LibraryBookEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(LibraryBookEvent::class)->latest('created_at');
    }

    /** @return BelongsTo<User, $this> */
    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function publishedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'published_by_user_id');
    }

    /** @param Builder<LibraryBook> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', self::STATUS_PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->whereNull('archived_at');
    }

    protected function casts(): array
    {
        return [
            'published_at' => 'immutable_datetime',
            'archived_at' => 'immutable_datetime',
        ];
    }
}
