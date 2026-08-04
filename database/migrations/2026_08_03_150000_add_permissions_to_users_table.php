<?php

use App\Support\Permissions;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_super_admin')->default(false)->after('password');
            $table->json('permissions')->nullable()->after('is_super_admin');
        });

        $superAdminEmail = config('permissions.super_admin_email');

        // ترقية حساب المالك إلى سوبر أدمن.
        DB::table('users')
            ->where('email', $superAdminEmail)
            ->update(['is_super_admin' => true]);

        // أي حساب آخر موجود مسبقاً يحصل على صلاحيات السجلات كاملة
        // كي لا يفقد وصوله الحالي بعد تطبيق نظام الصلاحيات.
        DB::table('users')
            ->where('email', '!=', $superAdminEmail)
            ->update(['permissions' => json_encode([
                Permissions::SUBMISSIONS_VIEW,
                Permissions::SUBMISSIONS_EDIT,
                Permissions::SUBMISSIONS_DELETE,
                Permissions::SUBMISSIONS_PRINT,
            ])]);
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['is_super_admin', 'permissions']);
        });
    }
};
