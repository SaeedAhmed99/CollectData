<?php

namespace App\Providers;

use App\Models\Submission;
use App\Models\User;
use App\Support\Permissions;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // ترقيم صفحات مخصّص يدعم الاتجاه من اليمين إلى اليسار.
        Paginator::defaultView('vendor.pagination.arabic');
        Paginator::defaultSimpleView('vendor.pagination.arabic');

        $this->registerGates();
        $this->registerViewComposers();
    }

    /**
     * تسجيل بوابة لكل صلاحية في الفهرس، مع تجاوز كامل للسوبر أدمن.
     */
    private function registerGates(): void
    {
        Gate::before(fn (User $user) => $user->isSuperAdmin() ? true : null);

        foreach (Permissions::all() as $ability) {
            Gate::define($ability, fn (User $user) => $user->hasPermission($ability));
        }
    }

    private function registerViewComposers(): void
    {
        View::composer('components.layouts.admin', function ($view) {
            $user = auth()->user();

            $view->with([
                'submissionsTotal' => $user?->can(Permissions::SUBMISSIONS_VIEW)
                    ? Submission::count()
                    : null,
                'usersTotal' => $user?->can(Permissions::USERS_VIEW)
                    ? User::count()
                    : null,
            ]);
        });
    }
}
