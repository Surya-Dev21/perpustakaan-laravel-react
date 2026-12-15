<?php

namespace App\Providers;

use App\Models\Peminjaman;
use App\Observers\PeminjamanObserver;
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
        Peminjaman::observe(PeminjamanObserver::class);

        View::composer(['partials.user-navbar', 'partials.user-sidebar'], function ($view) {
            $activeLoanCount = 0;
            $hasOverdueLoan = false;
            $unreadNotificationCount = 0;

            if (auth()->check()) {
                $userId = auth()->id();
                $activeLoanCount = Peminjaman::where('user_id', $userId)
                    ->whereNull('tgl_pengembalian')
                    ->count();

                $hasOverdueLoan = Peminjaman::where('user_id', $userId)
                    ->whereNull('tgl_pengembalian')
                    ->whereDate('batas_peminjaman', '<', now()->toDateString())
                    ->exists();

                $unreadNotificationCount = auth()->user()->unreadNotifications()->count();
            }

            $view->with(compact('activeLoanCount', 'hasOverdueLoan', 'unreadNotificationCount'));
        });
    }
}
