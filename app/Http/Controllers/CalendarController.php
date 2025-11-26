<?php

namespace App\Http\Controllers;

use App\Models\DTLandingBooking;
use Illuminate\Http\Request;

class CalendarController extends Controller
{
    public function index()
    {
        $bookings = DTLandingBooking::with(['category', 'package', 'time'])->where('status', 1)->where('deleted', 0)->get();
        return view('dashboard.calendar.index', compact('bookings'));
    }
}
