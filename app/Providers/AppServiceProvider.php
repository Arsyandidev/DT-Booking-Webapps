<?php

namespace App\Providers;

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
        // Share booking data for notification navbar
        // \App\Models\DTLandingBooking::where('request', 'LANDING')->latest()->get();
        // view()->composer('*', function ($view) {
        //     $bookings = \App\Models\DTLandingBooking::where('request', 'LANDING')->where('is_read', 0)->latest()->get();
        //     $view->with('landingBookings', $bookings);
        // });
    }
}
