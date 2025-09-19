<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\DeletionRequest;
use App\Models\User;

class DeletionRequestPolicy
{
    protected function isAdminLike(User $u): bool
    {
        return in_array($u->role, [UserRole::SuperAdmin, UserRole::Admin], true);
    }

    public function viewAny(User $user): bool  { return $this->isAdminLike($user); }
    public function view(User $user, DeletionRequest $dr): bool
    {
        return $this->isAdminLike($user) || $dr->requester_id === $user->id;
    }
    public function create(User $user): bool   { return (bool)$user; } // أي مستخدم يطلب
    public function approve(User $user, DeletionRequest $dr): bool { return $this->isAdminLike($user); }
    public function reject(User $user, DeletionRequest $dr): bool  { return $this->isAdminLike($user); }
    public function delete(User $user, DeletionRequest $dr): bool  { return $user->role === UserRole::SuperAdmin; }
}
