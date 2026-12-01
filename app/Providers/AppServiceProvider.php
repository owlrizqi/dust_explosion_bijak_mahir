<?php

namespace App\Providers;
use Illuminate\Support\Facades\View;
use App\Models\User;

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
        View::composer(['layouts.navigation-admin', 'layouts.navigation-super-admin'], function ($view) {
            $processedCount = User::where('status', 'processed')->count();
            $view->with('processedCount', $processedCount);
        });
    }
}
