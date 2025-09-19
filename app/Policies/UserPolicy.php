<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\User;

class UserPolicy
{
    // ترتيب للأدوار لتسهيل المقارنة
    protected function rank(UserRole $role): int
    {
        return match ($role) {
            UserRole::SuperAdmin => 4,
            UserRole::Admin      => 3,
            UserRole::Manager    => 2,
            UserRole::User       => 1,
        };
    }

    protected function higher(User $actor, User $target): bool
    {
        return $this->rank($actor->role) > $this->rank($target->role);
    }


    public function viewAny(User $auth): bool
    {
        // عدّلها حسب نظامك، مثال: Admin أو SuperAdmin
        return in_array($auth->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function view(User $auth, User $target): bool
    {
        // يشوف نفسه أو مسؤولين يشوفوا الكل
        return $auth->id === $target->id
            || in_array($auth->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function create(User $auth): bool
    {
        // إنشاء مستخدمين جدد: Admin أو SuperAdmin
        return in_array($auth->role, [UserRole::Admin, UserRole::SuperAdmin], true);
    }

    public function update(User $auth, User $target): bool
    {
        // Super Admin: يحدِّث أي مستخدم
        if ($auth->role === UserRole::SuperAdmin) return true;

        // Admin: لا يعدّل Super Admin
        if ($target->role === UserRole::SuperAdmin) return false;

        // Admin: يعدّل غيره (بدون تصعيد إلى Super Admin – هنمنعها في الكنترولر)
        return $auth->role === UserRole::Admin || $auth->id === $target->id;
    }

    public function delete(User $auth, User $target): bool
    {
        // فقط Super Admin، ولا يحذف نفسه
        return $auth->role === UserRole::SuperAdmin && $auth->id !== $target->id;
    }

    public function restore(User $auth, User $target): bool
    {
        return $this->delete($auth, $target);
    }

    public function forceDelete(User $auth, User $target): bool
    {
        return $this->delete($auth, $target);
    }

    // صلاحية مخصّصة لتصعيد الدور إلى Super Admin
    public function promoteToSuperAdmin(User $auth, User $target): bool
    {
        return $auth->role === UserRole::SuperAdmin;
    }
}
