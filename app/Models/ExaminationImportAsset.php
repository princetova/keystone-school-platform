<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * @property string $original_name
 * @property string $stored_path
 * @property string $media_type
 * @property int $file_size
 * @property string|null $warning
 */
class ExaminationImportAsset extends Model
{
    protected $fillable = ['examination_import_job_id', 'original_name', 'stored_path', 'media_type', 'file_size', 'review_status', 'warning'];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return ['file_size' => 'integer'];
    }
}
