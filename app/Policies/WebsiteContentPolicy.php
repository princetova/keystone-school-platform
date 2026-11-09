<?php

namespace App\Policies;

use App\Models\User;
use App\Models\WebsiteContent;

class WebsiteContentPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->canManage($user);
    }

    public function view(User $user, WebsiteContent $content): bool
    {
        return $this->canManage($user);
    }

    public function create(User $user): bool
    {
        return $this->canManage($user);
    }

    public function update(User $user, WebsiteContent $content): bool
    {
        return $this->canManage($user) && $content->status !== WebsiteContent::STATUS_ARCHIVED;
    }

    public function publish(User $user, WebsiteContent $content): bool
    {
        return $this->canManage($user) && $content->status !== WebsiteContent::STATUS_ARCHIVED;
    }

    public function archive(User $user, WebsiteContent $content): bool
    {
        return $this->canManage($user) && $content->status !== WebsiteContent::STATUS_ARCHIVED;
    }

    private function canManage(User $user): bool
    {
        return $user->hasVerifiedEmail() && $user->can_manage_website_content;
    }
}
