<?php

namespace App\Support;

use App\Models\User;

final class Navigation
{
    /**
     * أول صفحة يستطيع الحساب الوصول إليها بعد تسجيل الدخول.
     */
    public static function landingRoute(?User $user): string
    {
        if ($user?->hasPermission(Permissions::SUBMISSIONS_VIEW)) {
            return route('admin.submissions.index', absolute: false);
        }

        if ($user?->hasPermission(Permissions::USERS_VIEW)) {
            return route('admin.users.index', absolute: false);
        }

        return route('admin.no-access', absolute: false);
    }
}
