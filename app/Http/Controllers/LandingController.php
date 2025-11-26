<?php

namespace App\Http\Controllers;

use App\Models\DTLandingBooking;
use App\Models\DTLandingPackage;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $bookings = DTLandingBooking::with('time')
            ->where('status', 1)
            ->where('deleted', 0)
            ->get();

        $services = DTLandingPackage::where('deleted', 0)->get();
        return view('landing.index', compact('bookings', 'services'));
    }
}
