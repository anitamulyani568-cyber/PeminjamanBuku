<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Throwable;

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
        try {
            if (Schema::hasTable('users')) {
                $admin = config('library.default_admin');

                User::updateOrCreate(
                    ['email' => $admin['email']],
                    [
                        'name' => $admin['name'],
                        'password' => $admin['password'],
                        'role' => User::ROLE_ADMIN,
                    ]
                );
            }
        } catch (Throwable) {
            // Skip automatic admin seeding when the database connection is not ready yet.
        }
    }
}
