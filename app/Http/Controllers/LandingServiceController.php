<?php

namespace App\Http\Controllers;

use App\Models\DTLandingBooking;
use App\Models\DTLandingPackage;
use App\Models\DTLandingTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LandingServiceController extends Controller
{
    public function index()
    {
        $services = DTLandingPackage::where('deleted', 0)->get();
        return view('landing.service.index', compact('services'));
    }

    public function detail($slug)
    {
        $service = DTLandingPackage::where('slug', $slug)->where('deleted', 0)->firstOrFail();
        $bookings = DTLandingBooking::with('time')
            ->where('status', 1)
            ->where('deleted', 0)
            ->get();
        $times = DTLandingTime::where('deleted', 0)->get();
        return view('landing.service.detail', compact('service', 'bookings', 'times'));
    }

    public function store(Request $request)
    {
        $category_id = $request->category_id;
        $package_id = $request->package_id;
        $selected_date = $request->selectedDate;
        $selected_time = $request->selectedTime;

        DB::beginTransaction();
        try {
            $rules = [
                'category_id'           => 'required',
                'package_id'            => 'required',
                'name'                  => 'required|string|max:125',
                'email'                 => 'required|email|max:125',
                'phone'                 => 'required|string|max:25',
            ];

            $validatedData = $request->validate($rules);

            $booking = new DTLandingBooking();
            $booking->category_id        = $category_id;
            $booking->package_id         = $package_id;
            $booking->name               = $validatedData['name'];
            $booking->email              = $validatedData['email'];
            $booking->phone              = $validatedData['phone'];
            $booking->booking_date       = $selected_date;
            $booking->booking_date_end   = $request->booking_date_end;
            if ($booking->booking_date_end  == null) {
                $booking->all_day = false;
            } else {
                $booking->all_day = true;
            }
            $booking->time_start       = $selected_time;
            $booking->additional_requests = $request->additional_requests;
            $booking->is_read = 0;
            $booking->save();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Booking berhasil disimpan.',
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => 'Failed: ' . $th->getMessage(),
            ]);
        }
    }
}
