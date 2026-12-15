<?php

namespace App\Providers;

use App\Models\MenuItem;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Gate;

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
        View::composer('layouts.template-1', function ($view) {
            if (! array_key_exists('navItems', $view->getData())) {
                $view->with('navItems', MenuItem::activeTree());
            }
        });
        $this->configureDefaults();
        Gate::define('admin', fn(User $user) =>
        strtolower(trim($user->name)) === 'system admin');

        Gate::define('media', fn(User $user) =>
        in_array(strtolower(trim($user->name)), ['ccd', 'system admin']));
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(
            fn(): ?Password => app()->isProduction()
                ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
                : null,
        );
    }
}
