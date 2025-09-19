<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\ActivityLog;
use App\Models\User;

class ActivityLogPolicy
{
    // Only SuperAdmin can see logs (كما طلبت سابقًا)
    public function viewAny(User $u): bool
    {
        return $u->role === UserRole::SuperAdmin;
    }

    public function view(User $u, ActivityLog $l): bool
    {
        return $this->viewAny($u);
    }

    // Allow Admin & SuperAdmin to archive/restore (لن يؤثر لأن الوصول للّوحة محصور بـ viewAny=SuperAdmin)
    public function archive(User $u, ActivityLog $l): bool
    {
        return in_array($u->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function restore(User $u, ActivityLog $l): bool
    {
        return in_array($u->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function forceDelete(User $u, ActivityLog $l): bool
    {
        return $u->role === UserRole::SuperAdmin;
    }
}
