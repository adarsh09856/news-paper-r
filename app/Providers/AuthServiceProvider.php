<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Laravel\Passport\Passport;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array
     */
    protected $policies = [
        // 'App\Models\Model' => 'App\Policies\ModelPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     *
     * @return void
     */
    public function boot()
    {
        $this->registerPolicies();

        Gate::define('isSuperAdmin', fn (User $user) => $user->hasRole('super-admin'));
        Gate::define('isAdmin', fn (User $user) => $user->hasRole('admin'));
        Gate::define('isEditor', fn (User $user) => $user->hasRole('editor'));
        Gate::define('isAccountent', fn (User $user) => $user->hasRole('accountent'));
        Gate::define('isReporter', fn (User $user) => $user->hasRole('reporter'));
        Gate::define('canManageNewsroom', fn (User $user) => $user->hasRole('super-admin') || $user->hasRole('admin') || $user->hasRole('editor'));
        Gate::define('canManageSystem', fn (User $user) => $user->hasRole('super-admin'));

        Passport::routes();
//        Passport::tokensExpireIn(now()->addDays(30));
//        Passport::refreshTokensExpireIn(now()->addDays(30));
//        Passport::personalAccessTokensExpireIn(now()->addDays(30));
        Passport::enableImplicitGrant();
    }
}
