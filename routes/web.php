<?php

use App\Http\Controllers\Admin\SubmissionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\SubmissionFormController;
use App\Support\Permissions;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| الفورم العام — متاح بدون تسجيل دخول
|--------------------------------------------------------------------------
*/

Route::get('/', [SubmissionFormController::class, 'create'])->name('form.create');
Route::post('/', [SubmissionFormController::class, 'store'])->name('form.store');
Route::get('/submitted', [SubmissionFormController::class, 'success'])->name('form.success');

// تحقّق فوري من رقم الهوية — مُقيَّد بـ 30 طلباً في الدقيقة لكل عنوان
// كي لا يُستخدم في تخمين أرقام الهويات المُسجَّلة.
Route::get('/check-id-number', [SubmissionFormController::class, 'checkIdNumber'])
    ->middleware('throttle:30,1')
    ->name('form.check-id');

/*
|--------------------------------------------------------------------------
| لوحة التحكم — تتطلب تسجيل الدخول + الصلاحية المناسبة
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->prefix('dashboard')->name('admin.')->group(function () {

    // صفحة تُعرض للحساب الذي لا يملك أي صلاحية.
    Route::view('/no-access', 'admin.no-access')->name('no-access');

    /* ---------------- سجلات البيانات ---------------- */
    Route::get('/', [SubmissionController::class, 'index'])
        ->middleware('can:'.Permissions::SUBMISSIONS_VIEW)
        ->name('submissions.index');

    Route::prefix('submissions')->name('submissions.')->group(function () {
        Route::get('{submission}', [SubmissionController::class, 'show'])
            ->middleware('can:'.Permissions::SUBMISSIONS_VIEW)
            ->name('show');

        Route::get('{submission}/edit', [SubmissionController::class, 'edit'])
            ->middleware('can:'.Permissions::SUBMISSIONS_EDIT)
            ->name('edit');

        Route::put('{submission}', [SubmissionController::class, 'update'])
            ->middleware('can:'.Permissions::SUBMISSIONS_EDIT)
            ->name('update');

        Route::delete('{submission}', [SubmissionController::class, 'destroy'])
            ->middleware('can:'.Permissions::SUBMISSIONS_DELETE)
            ->name('destroy');

        Route::get('{submission}/print', [SubmissionController::class, 'print'])
            ->middleware('can:'.Permissions::SUBMISSIONS_PRINT)
            ->name('print');
    });

    /* ---------------- إدارة المستخدمين ---------------- */
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])
            ->middleware('can:'.Permissions::USERS_VIEW)
            ->name('index');

        Route::get('create', [UserController::class, 'create'])
            ->middleware('can:'.Permissions::USERS_CREATE)
            ->name('create');

        Route::post('/', [UserController::class, 'store'])
            ->middleware('can:'.Permissions::USERS_CREATE)
            ->name('store');

        Route::get('{user}/edit', [UserController::class, 'edit'])
            ->middleware('can:'.Permissions::USERS_EDIT)
            ->name('edit');

        Route::put('{user}', [UserController::class, 'update'])
            ->middleware('can:'.Permissions::USERS_EDIT)
            ->name('update');

        Route::delete('{user}', [UserController::class, 'destroy'])
            ->middleware('can:'.Permissions::USERS_DELETE)
            ->name('destroy');
    });
});

require __DIR__.'/auth.php';
