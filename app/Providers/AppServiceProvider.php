<?php

namespace App\Providers;

use App\Http\Controllers\Backend\MenuController;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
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
        // Frontend views
        $frontendViews = resource_path('views/frontend');

        $this->loadViewsFrom($frontendViews, 'frontend');
        Blade::anonymousComponentPath($frontendViews.'/components');

        // Backend sidebar menus
        View::composer('backend.partials.sidebar', function ($view) {

            $menuController = app(MenuController::class);

            $view->with('menus', $menuController->getMenus());

        });
    }
}
