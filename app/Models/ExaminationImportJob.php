<?php

namespace App\Models;

use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * @property string $id
 * @property int $examination_draft_id
 * @property string $original_filename
 * @property string $stored_path
 * @property string $status
 * @property CarbonImmutable|null $confirmed_at
 * @property array<string, mixed>|null $parsed_payload
 * @property list<string>|null $warnings
 * @property list<string>|null $errors
 * @property-read Collection<int, ExaminationImportAsset> $assets
 */
class ExaminationImportJob extends Model
{
    use HasUuids;

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['examination_draft_id', 'uploaded_by_user_id', 'original_filename', 'stored_path', 'sha256', 'file_size', 'status', 'parsed_payload', 'warnings', 'errors', 'processed_at', 'confirmed_at'];

    /** @return BelongsTo<ExaminationDraft, $this> */
    public function examinationDraft(): BelongsTo
    {
        return $this->belongsTo(ExaminationDraft::class);
    }

    /** @return HasMany<ExaminationImportAsset, $this> */
    public function assets(): HasMany
    {
        return $this->hasMany(ExaminationImportAsset::class);
    }

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['file_size' => 'integer', 'parsed_payload' => 'array', 'warnings' => 'array', 'errors' => 'array', 'processed_at' => 'immutable_datetime', 'confirmed_at' => 'immutable_datetime'];
    }
}
