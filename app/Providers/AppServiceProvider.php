<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Schema;
use App\Models\Profile;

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
        /**
         * This sharing logic ensures that the $profile variable is available 
         * in ALL blade views (especially for your footer in app.blade.php).
         * The 'if' checks prevent errors during 'php artisan migrate'.
         */
        if (!app()->runningInConsole()) {
            if (Schema::hasTable('profiles')) {
                $profile = Profile::first();
                View::share('profile', $profile);
            }
        }
    }
}