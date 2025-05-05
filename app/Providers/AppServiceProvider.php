<?php

namespace App\Providers;

use App\Contracts\baseInterface;
use App\Contracts\messageInterface;
use App\Contracts\userInterface;
use App\Repositories\baseRepository;
use App\Contracts\roleInterface;
use App\Models\Role;
use App\Observers\RoleObserver;
use App\Repositories\messageRepository;
use App\Repositories\userRepository;
use App\Services\roles;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use App\Services\permissions;
use App\Repositories\permissionRepository;
use App\Services\configFiles;
use Carbon\Carbon;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    protected  $permissionService;

    public function register(): void
    {
        $this->app->bind(baseInterface::class, baseRepository::class);
        $this->app->bind(roleInterface::class, roles::class);
        $this->app->bind(userInterface::class, userRepository::class);
        $this->app->bind(messageInterface::class, messageRepository::class);

        // Register ConfigFileService to the service container
        $this->app->bind(configFiles::class, function ($app) {
            return new configFiles();
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Passport::enablePasswordGrant();
        Passport::tokensExpireIn(Carbon::now()->addMinutes(30));  // Set access token expiry to 30 minutes
        Passport::refreshTokensExpireIn(Carbon::now()->addDays(30));

        Role::observe(RoleObserver::class);
        //Passport::routes();
        $this->permissionService = $this->app->make(permissions::class);
        // Dynamically define gates for each permission
        $this->permissionService->all()->each(function ($permission) {
            Gate::define($permission->name, function ($user) use ($permission) {
                // Check if the user has the permission
                return $user->hasPermissionTo($permission->name);
            });
        });
    }
}
