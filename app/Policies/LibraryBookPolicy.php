<?php

namespace App\Policies;

use App\Models\LibraryBook;
use App\Models\StudentRecord;
use App\Models\User;

class LibraryBookPolicy
{
    public function manage(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_manage_learning_library;
    }

    public function viewAsStudent(User $user, LibraryBook $book): bool
    {
        if (! $user->hasVerifiedEmail() || $book->status !== LibraryBook::STATUS_PUBLISHED || ($book->published_at !== null && $book->published_at->isFuture()) || $book->archived_at !== null) {
            return false;
        }

        return StudentRecord::query()
            ->where('user_id', $user->id)
            ->whereNotNull('activated_at')
            ->exists();
    }
}
