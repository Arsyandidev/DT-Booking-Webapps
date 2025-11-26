<?php

namespace App\Http\Controllers;

use App\Models\DTCategory;
use App\Models\DTLandingBooking;
use App\Models\DTLandingPackage;
use App\Models\DTLandingTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $booking = DTLandingBooking::where('deleted', 0)->count();
        return view('dashboard.booking.index', compact('booking'));
    }
    public function processUpdate(Request $request)
    {
        $process_id = $request->process_id;
        $status = $request->status;

        DB::beginTransaction();
        try {
            $booking = DTLandingBooking::where('id', $process_id)->where('deleted', 0)->first();
            if (!$booking) {
                return response()->json(['status' => 'error', 'message' => 'Booking not found.']);
            }
            $booking->process = $status;
            $booking->save();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Booking status updated.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to update booking status.']);
        }
    }

    public function insertLink(Request $request)
    {
        $id = $request->id;
        $link = $request->link;

        DB::beginTransaction();
        try {
            $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
            if (!$booking) {
                return response()->json(['status' => 'error', 'message' => 'Booking not found.']);
            }
            if ($booking->process != 2) {
                return response()->json(['status' => 'error', 'message' => 'Booking must be finished to insert link.']);
            }
            $booking->link = $link;
            $booking->save();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Link berhasil disimpan.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Gagal menyimpan link.']);
        }
    }
    public function list()
    {
        $bookings = DTLandingBooking::where('status', 1)->where('deleted', 0)->orderBy('id', 'desc')->get();
        return view('dashboard.booking.list', compact('bookings'));
    }

    public function notSet(Request $request)
    {
        $process_id = $request->process_id;

        DB::beginTransaction();
        try {
            $booking = DTLandingBooking::where('id', $process_id)->where('deleted', 0)->first();
            $booking->process = 0;
            $booking->save();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Booking status updated to Not Set.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to update booking status.']);
        }
    }

    public function editing(Request $request)
    {
        $process_id = $request->process_id;

        DB::beginTransaction();
        try {
            $booking = DTLandingBooking::where('id', $process_id)->where('deleted', 0)->first();
            $booking->process = 1;
            $booking->save();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Booking status updated to Editing.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to update booking status.']);
        }
    }

    public function done(Request $request)
    {
        $process_id = $request->process_id;

        DB::beginTransaction();
        try {
            $booking = DTLandingBooking::where('id', $process_id)->where('deleted', 0)->first();
            $booking->process = 2;
            $booking->save();

            DB::commit();
            return response()->json(['status' => 'success', 'message' => 'Booking status updated to Done.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => 'Failed to update booking status.']);
        }
    }
}
