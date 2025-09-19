<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    public function create(User $user): bool { return (bool)$user; }

    public function update(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id || in_array($user->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function delete(User $user, Comment $comment): bool
    {
        // حذف التعليقات مسموح لصاحبها فورًا
        return $user->id === $comment->user_id || in_array($user->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }
}
