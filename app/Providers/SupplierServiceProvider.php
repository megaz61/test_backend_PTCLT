<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class SupplierServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind(
            \App\Contracts\SupplierExportInterface::class,
            \App\Services\SupplierExportService::class
        );

        $this->app->bind(
            \App\Contracts\SupplierImportInterface::class,
            \App\Services\SupplierImportService::class
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
