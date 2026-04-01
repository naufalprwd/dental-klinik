<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthorizationServiceProvider extends ServiceProvider
{
    public function register()
    {
        //
    }

    public function boot()
    {
        // Admin gates
        Gate::define('admin-access', function ($user) {
            return $user->role === 'admin';
        });

        // Doctor gates
        Gate::define('doctor-access', function ($user) {
            return $user->role === 'doctor';
        });

        // Receptionist gates
        Gate::define('receptionist-access', function ($user) {
            return $user->role === 'resepsionis';
        });

        // Specific permissions for Doctor
        Gate::define('view-patients', function ($user) {
            return in_array($user->role, ['admin', 'doctor', 'resepsionis']);
        });

        Gate::define('manage-patients', function ($user) {
            return in_array($user->role, ['admin', 'resepsionis']);
        });

        Gate::define('manage-odontogram', function ($user) {
            return in_array($user->role, ['admin', 'doctor']);
        });

        Gate::define('manage-treatments', function ($user) {
            return in_array($user->role, ['admin', 'doctor']);
        });

        Gate::define('view-appointments', function ($user) {
            return in_array($user->role, ['admin', 'doctor', 'resepsionis']);
        });

        Gate::define('manage-appointments', function ($user) {
            return in_array($user->role, ['admin', 'resepsionis']);
        });

        Gate::define('manage-medical-records', function ($user) {
            return in_array($user->role, ['admin', 'doctor', 'resepsionis']);
        });

        Gate::define('view-medical-records', function ($user) {
            return in_array($user->role, ['admin', 'doctor', 'resepsionis']);
        });

        Gate::define('view-informed-consent', function ($user) {
            return in_array($user->role, ['admin', 'doctor', 'resepsionis']);
        });

        Gate::define('manage-informed-consent', function ($user) {
            return in_array($user->role, ['admin', 'doctor']);
        });

        Gate::define('view-financial-consent', function ($user) {
            return in_array($user->role, ['admin', 'doctor', 'resepsionis']);
        });

        Gate::define('manage-financial-consent', function ($user) {
            return in_array($user->role, ['admin', 'resepsionis']);
        });

        Gate::define('manage-receivables', function ($user) {
            return in_array($user->role, ['admin', 'resepsionis']);
        });
    }
}