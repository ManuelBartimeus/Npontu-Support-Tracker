<?php

namespace App\Providers;

use App\Models\Activity;
use App\Models\User;
use App\Policies\ActivityPolicy;
use App\Policies\UserPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     */
    protected $policies = [
        Activity::class => ActivityPolicy::class,
        User::class     => UserPolicy::class,
    ];

    public function boot(): void
    {
        $this->registerPolicies();

        // Admin gets all gates automatically
        Gate::before(function (User $user, string $ability) {
            // Admin can do anything
            if ($user->isAdmin()) {
                return true;
            }
        });
    }
}
