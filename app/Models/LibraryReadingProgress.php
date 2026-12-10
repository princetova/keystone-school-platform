<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibraryReadingProgress extends Model
{
    protected $table = 'library_reading_progress';

    protected $fillable = [
        'student_record_id', 'library_book_id', 'last_chapter_id', 'last_position', 'progress_percent',
        'started_at', 'last_read_at', 'completed_at',
    ];

    /** @return BelongsTo<StudentRecord, $this> */
    public function student(): BelongsTo
    {
        return $this->belongsTo(StudentRecord::class, 'student_record_id');
    }

    /** @return BelongsTo<LibraryBook, $this> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'library_book_id');
    }

    /** @return BelongsTo<LibraryChapter, $this> */
    public function lastChapter(): BelongsTo
    {
        return $this->belongsTo(LibraryChapter::class, 'last_chapter_id');
    }

    protected function casts(): array
    {
        return [
            'progress_percent' => 'decimal:2',
            'started_at' => 'immutable_datetime',
            'last_read_at' => 'immutable_datetime',
            'completed_at' => 'immutable_datetime',
        ];
    }
}
