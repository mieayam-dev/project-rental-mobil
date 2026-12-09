<?php

namespace App\Providers;

use App\Models\TransaksiRental;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer('layouts.admin', function ($view): void {
            $pendingCount = TransaksiRental::query()
                ->where('status', 'Menunggu Konfirmasi')
                ->count();

            $view->with('pendingCount', $pendingCount);
        });
    }
}
