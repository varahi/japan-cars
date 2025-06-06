<?php

namespace App\Providers;

use App\Http\View\Composers\SitePageComposer;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;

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
        // For all view
        View::composer('*', SitePageComposer::class);

        // Если хотите использовать только для определенных представлений, укажите их:
        // View::composer(['index', 'page.show'], SitePageComposer::clas
    }
}
