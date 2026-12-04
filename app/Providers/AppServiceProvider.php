<?php

namespace App\Providers;

use Illuminate\Support\Facades\Blade;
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
        $frontendViews = resource_path('views/frontend');

        $this->loadViewsFrom($frontendViews, 'frontend');
        Blade::anonymousComponentPath($frontendViews.'/components');
    }
}
