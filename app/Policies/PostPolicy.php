<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    public function viewAny(?User $user): bool { return true; } // المشاهدة عامة
    public function view(?User $user, Post $post): bool { return true; }

    public function create(User $user): bool { return (bool)$user; } // أي مستخدم مسجّل

    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || in_array($user->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    // سنستخدمها لطلب حذف (مش حذف فوري)
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || in_array($user->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function restore(User $user, Post $post): bool
    {
        return in_array($user->role, [UserRole::Admin, UserRole::SuperAdmin], true) || $user->id === $post->user_id;
    }

    public function forceDelete(User $user, Post $post): bool
    {
        return $user->role === UserRole::SuperAdmin;
    }
}
