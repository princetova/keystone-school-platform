<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LibraryChapter extends Model
{
    protected $fillable = ['library_book_id', 'chapter_number', 'title', 'body'];

    /** @return BelongsTo<LibraryBook, $this> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'library_book_id');
    }
}
