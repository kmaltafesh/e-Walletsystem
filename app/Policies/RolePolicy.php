<?php

namespace App\Policies;

use App\Models\User;

class RolePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه مشاهدة الأدوار
    }

    public function view(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه مشاهدة تفاصيل الدور
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه إنشاء دور جديد
    }

    public function update(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه تعديل الدور
    }

    public function delete(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه حذف الدور
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin'); // حذف جماعي للأدوار
    }
}
