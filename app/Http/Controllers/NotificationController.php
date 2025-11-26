<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DTLandingBooking;

class NotificationController extends Controller
{
    public function bookingContent()
    {
        $landingBookings = DTLandingBooking::where('is_read', 0)->latest()->get();
        return view('layouts.components.notification-content', compact('landingBookings'));
    }

    public function bookingToast()
    {
        $landingBookings = DTLandingBooking::where('is_read', 0)->latest()->get();
        return view('layouts.components.notification-toast', compact('landingBookings'));
    }
}
