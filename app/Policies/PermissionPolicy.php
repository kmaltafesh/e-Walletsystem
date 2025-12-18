<?php

namespace App\Policies;

use App\Models\Permission;
use App\Models\User;

class PermissionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه مشاهدة الصلاحيات
    }

    public function view(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه مشاهدة تفاصيل الصلاحية
    }

    public function create(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه إنشاء صلاحية جديدة
    }

    public function update(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه تعديل الصلاحية
    }

    public function delete(User $user): bool
    {
        return $user->hasRole('admin'); // فقط الادمن يمكنه حذف الصلاحية
    }

    public function deleteAny(User $user): bool
    {
        return $user->hasRole('admin'); // حذف جماعي للصلاحيات
    }
}
