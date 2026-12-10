<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $assignment_id
 * @property int $uploaded_by_user_id
 * @property string $original_name
 * @property string $stored_path
 * @property string $mime_type
 * @property int $size_bytes
 * @property-read Assignment $assignment
 */
class AssignmentMaterial extends Model
{
    protected $fillable = [
        'assignment_id', 'uploaded_by_user_id', 'original_name', 'stored_path',
        'mime_type', 'size_bytes',
    ];

    /** @return BelongsTo<Assignment, $this> */
    public function assignment(): BelongsTo
    {
        return $this->belongsTo(Assignment::class);
    }
}
