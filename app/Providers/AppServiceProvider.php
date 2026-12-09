<?php

namespace App\Providers;

use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Pakai tampilan pagination bergaya Bootstrap (cocok dengan CSS di layout)
        Paginator::useBootstrapFive();
    }
}