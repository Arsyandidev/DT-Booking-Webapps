<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\DTLandingBooking;

class BookingController extends Controller
{
    // GET /api/booked-times?date=YYYY-MM-DD
    public function getBookedTimes(Request $request)
    {
        $date = $request->query('date');
        if (!$date) {
            return response()->json([], 200);
        }
        // Ambil semua booking di tanggal tersebut
        $bookings = DTLandingBooking::where('booking_date', $date)->get();
        // Ambil jam yang sudah terpakai
        $bookedTimes = $bookings->pluck('time_start')->unique()->values()->all();
        return response()->json($bookedTimes, 200);
    }
}
