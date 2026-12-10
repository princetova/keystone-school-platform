<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibraryBookmark extends Model
{
    protected $fillable = ['student_record_id', 'library_book_id', 'library_chapter_id', 'position', 'label'];

    /** @return BelongsTo<LibraryBook, $this> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'library_book_id');
    }

    /** @return BelongsTo<LibraryChapter, $this> */
    public function chapter(): BelongsTo
    {
        return $this->belongsTo(LibraryChapter::class, 'library_chapter_id');
    }
}
