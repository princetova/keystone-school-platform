<?php

namespace App\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** @property CarbonInterface $created_at */
class LibraryBookEvent extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['library_book_id', 'actor_user_id', 'action', 'from_status', 'to_status', 'context'];

    /** @return BelongsTo<LibraryBook, $this> */
    public function book(): BelongsTo
    {
        return $this->belongsTo(LibraryBook::class, 'library_book_id');
    }

    /** @return BelongsTo<User, $this> */
    public function actor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'actor_user_id');
    }

    protected function casts(): array
    {
        return ['context' => 'array'];
    }
}
