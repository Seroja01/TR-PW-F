<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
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
        // Pagination pakai tampilan Bootstrap 5 (bawaan Laravel pakai Tailwind,
        // makanya panah jadi raksasa kalau proyek pakai Bootstrap)
        Paginator::useBootstrapFive();
    }
}
