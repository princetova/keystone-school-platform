<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Private authenticated school communication. It is intentionally separate from WebsiteContent.
 *
 * @property int $id
 * @property string $title
 * @property string $body
 * @property string $category
 * @property string $priority
 * @property string $audience_type
 * @property int|null $audience_id
 * @property string $state
 * @property CarbonInterface|null $publish_at
 * @property CarbonInterface|null $expires_at
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $archived_at
 * @property int $author_user_id
 * @property int|null $reviewer_user_id
 * @property int|null $publisher_user_id
 */
class Announcement extends Model
{
    public const AUDIENCE_ALL = 'all';

    public const AUDIENCE_STUDENTS = 'students';

    public const AUDIENCE_PARENTS = 'parents';

    public const AUDIENCE_STAFF = 'staff';

    public const AUDIENCE_GRADE = 'grade';

    public const AUDIENCE_OFFERING = 'offering';

    public const AUDIENCE_STUDENT = 'student';

    public const STATE_DRAFT = 'draft';

    public const STATE_SUBMITTED = 'submitted';

    public const STATE_UNDER_REVIEW = 'under_review';

    public const STATE_APPROVED = 'approved';

    public const STATE_SCHEDULED = 'scheduled';

    public const STATE_PUBLISHED = 'published';

    public const STATE_RETURNED = 'returned';

    public const STATE_ARCHIVED = 'archived';

    protected $fillable = [
        'title', 'body', 'category', 'priority', 'audience_type', 'audience_id',
        'academic_session_id', 'school_term_id', 'related_route', 'state', 'review_feedback',
        'publish_at', 'expires_at', 'submitted_at', 'reviewed_at', 'published_at', 'archived_at',
        'author_user_id', 'reviewer_user_id', 'publisher_user_id', 'created_by_user_id', 'updated_by_user_id',
    ];

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewer_user_id');
    }

    /** @return BelongsTo<User, $this> */
    public function publisher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'publisher_user_id');
    }

    /** @return BelongsTo<AcademicSession, $this> */
    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    /** @return BelongsTo<SchoolTerm, $this> */
    public function schoolTerm(): BelongsTo
    {
        return $this->belongsTo(SchoolTerm::class);
    }

    /** @return HasMany<AnnouncementVersion, $this> */
    public function versions(): HasMany
    {
        return $this->hasMany(AnnouncementVersion::class);
    }

    /** @return HasMany<AnnouncementEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(AnnouncementEvent::class)->latest('created_at');
    }

    /** @return HasMany<AnnouncementRead, $this> */
    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    /** @param Builder<Announcement> $query */
    public function scopeTimeVisible(Builder $query): void
    {
        $query->whereIn('state', [self::STATE_PUBLISHED, self::STATE_SCHEDULED])
            ->whereNotNull('publish_at')->where('publish_at', '<=', now())
            ->whereNull('archived_at')
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    protected function casts(): array
    {
        return ['audience_id' => 'integer', 'publish_at' => 'immutable_datetime', 'expires_at' => 'immutable_datetime', 'submitted_at' => 'immutable_datetime', 'reviewed_at' => 'immutable_datetime', 'published_at' => 'immutable_datetime', 'archived_at' => 'immutable_datetime'];
    }
}
