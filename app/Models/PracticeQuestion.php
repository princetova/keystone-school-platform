<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

/**
 * A reusable practice question. It is deliberately separate from official
 * examination drafts and approved examination snapshots.
 *
 * @property int $id
 * @property int $school_grade_id
 * @property int $subject_id
 * @property string $topic
 * @property string $difficulty
 * @property string $question_type
 * @property string $collection_name
 * @property string $source_type
 * @property string $source_label
 * @property string|null $source_reference
 * @property CarbonInterface|null $rights_verified_at
 * @property int|null $rights_verified_by_user_id
 * @property string $status
 * @property CarbonInterface|null $published_at
 * @property CarbonInterface|null $archived_at
 * @property-read SchoolGrade $schoolGrade
 * @property-read Subject $subject
 * @property-read PracticeQuestionVersion $currentVersion
 */
class PracticeQuestion extends Model
{
    public const STATUS_DRAFT = 'draft';

    public const STATUS_REVIEW = 'review';

    public const STATUS_PUBLISHED = 'published';

    public const STATUS_ARCHIVED = 'archived';

    public const TYPE_OBJECTIVE = 'objective';

    public const SOURCE_KEYSTONE = 'keystone_original';

    public const SOURCE_VERIFIED_PAST = 'verified_past_question';

    protected $fillable = [
        'school_grade_id', 'subject_id', 'topic', 'difficulty', 'question_type', 'collection_name',
        'source_type', 'source_label', 'source_reference', 'rights_verified_at', 'rights_verified_by_user_id',
        'status', 'created_by_user_id', 'updated_by_user_id', 'reviewed_by_user_id', 'published_by_user_id',
        'published_at', 'archived_at',
    ];

    /** @return BelongsTo<SchoolGrade, $this> */
    public function schoolGrade(): BelongsTo
    {
        return $this->belongsTo(SchoolGrade::class);
    }

    /** @return BelongsTo<Subject, $this> */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /** @return HasMany<PracticeQuestionVersion, $this> */
    public function versions(): HasMany
    {
        return $this->hasMany(PracticeQuestionVersion::class)->orderByDesc('version_number');
    }

    /** @return HasOne<PracticeQuestionVersion, $this> */
    public function currentVersion(): HasOne
    {
        return $this->hasOne(PracticeQuestionVersion::class)->latestOfMany('version_number');
    }

    /** @return HasMany<PracticeQuestionEvent, $this> */
    public function events(): HasMany
    {
        return $this->hasMany(PracticeQuestionEvent::class)->latest('created_at');
    }

    /** @param Builder<PracticeQuestion> $query */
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
            'rights_verified_at' => 'immutable_datetime',
            'published_at' => 'immutable_datetime',
            'archived_at' => 'immutable_datetime',
        ];
    }
}
