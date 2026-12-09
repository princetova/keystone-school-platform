<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * @property int $id
 * @property string $content_type
 * @property int|null $category_id
 * @property string $title
 * @property string $slug
 * @property string|null $excerpt
 * @property string $body
 * @property string $status
 * @property CarbonInterface|null $event_starts_at
 * @property CarbonInterface|null $event_ends_at
 * @property string|null $event_location
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $archived_at
 * @property int|null $created_by
 * @property int|null $updated_by
 * @property CarbonInterface|null $created_at
 * @property CarbonInterface|null $updated_at
 */
#[Fillable(['content_type', 'category_id', 'title', 'slug', 'excerpt', 'body', 'status', 'published_at', 'archived_at', 'created_by', 'updated_by', 'event_starts_at', 'event_ends_at', 'event_location'])]
class WebsiteContent extends Model
{
    public const TYPE_SCHOOL_LIFE = 'school_life';

    public const TYPE_NEWS = 'news';

    public const TYPE_EVENT = 'event';

    public const STATUS_DRAFT = 'draft';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    /** @return BelongsTo<WebsiteContentCategory, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(WebsiteContentCategory::class, 'category_id');
    }

    /** @return HasMany<WebsiteContentMedia, $this> */
    public function media(): HasMany
    {
        return $this->hasMany(WebsiteContentMedia::class)->orderBy('sort_order')->orderBy('id');
    }

    /** @return HasOne<WebsiteContentMedia, $this> */
    public function featuredMedia(): HasOne
    {
        return $this->hasOne(WebsiteContentMedia::class)->where('role', WebsiteContentMedia::ROLE_FEATURED);
    }

    /** @return HasMany<WebsiteContentEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(WebsiteContentEvent::class)->latest('created_at');
    }

    /** @param Builder<WebsiteContent> $query */
    public function scopePubliclyVisible(Builder $query): void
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
            'event_starts_at' => 'immutable_datetime',
            'event_ends_at' => 'immutable_datetime',
            'archived_at' => 'immutable_datetime',
        ];
    }
}
