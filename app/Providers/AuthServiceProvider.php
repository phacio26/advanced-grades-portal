<?php

namespace App\Providers;

// use Illuminate\Support\Facades\Gate; // REMOVED TO SHOW THE FIX
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate; // <-- THIS IS THE FIX. WE ARE ADDING THIS LINE.

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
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

        Gate::define('is_admin', function($user) {
            return $user->role == 'admin';
        });

        Gate::define('is_student', function($user) {
            return $user->role == 'student';
        });
    }
}