<?php

namespace App\Http\Controllers;

use App\Models\DTCategory;
use App\Models\DTLandingBooking;
use App\Models\DTLandingPackage;
use App\Models\DTLandingTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingRequestController extends Controller
{
    public function index()
    {
        return view('dashboard.booking_request.index');
    }

    public function list()
    {
        $bookings = DTLandingBooking::where('deleted', 0)->orderBy('id', 'desc')->get();
        return view('dashboard.booking_request.list', compact('bookings'));
    }

    public function add(Request $request)
    {
        $id = $request->id;
        $categories = DTCategory::where('deleted', 0)->get();
        $services = DTLandingPackage::where('deleted', 0)->get();
        $times = DTLandingTime::where('deleted', 0)->get();
        $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
        return view('dashboard.booking_request.add', compact('booking', 'categories', 'services', 'times'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

            // Validasi: Cek apakah sudah ada booking di tanggal dan jam yang sama
            $existing = DTLandingBooking::where('booking_date', $request->booking_date)
                ->where('time_start', $request->time_start)
                ->where('deleted', 0)
                ->when($id, function($q) use ($id) {
                    return $q->where('id', '!=', $id);
                })
                ->first();
            if ($existing) {
                return response()->json([
                    'status' => 400,
                    'message' => 'Jam pada tanggal tersebut sudah terpakai. Silakan pilih jam lain.',
                ], 400);
            }

        DB::beginTransaction();
        try {
            $rules = [
                'category_id'           => 'required',
                'package_id'            => 'required',
                'name'                  => 'required|string|max:125',
                'email'                 => 'nullable|email|max:125',
                'phone'                 => 'required|string|max:25',
                'booking_date'          => 'required|date',
                'time_start'            => 'required',
                'name_fg'               => 'required|string|max:125',
                'name_opt'              => 'required|string|max:125',
                'payment'               => 'required',
                'payment_method'        => 'required',
            ];

            $validatedData = $request->validate($rules);

            if (!$id) {
                $booking = new DTLandingBooking();
            } else {
                $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
            }

            $booking->category_id        = $validatedData['category_id'];
            $booking->package_id         = $validatedData['package_id'];
            $booking->name               = $validatedData['name'];
            $booking->email              = $validatedData['email'];
            $booking->phone              = $validatedData['phone'];
            $booking->booking_date       = $validatedData['booking_date'];
            if ($booking->booking_date_end  == null) {
                $booking->all_day = false;
            } else {
                $booking->all_day = true;
            }
            $booking->time_start       = $validatedData['time_start'];
            $booking->additional_requests = $request->additional_requests;
            $booking->process            = $booking->process ?? 0;
            $booking->link               = $request->link ?? null;
            $booking->status              = 1;
            $booking->name_fg            = $validatedData['name_fg'];
            $booking->name_opt           = $validatedData['name_opt'];
            $booking->payment            = str_replace(['.', ','], ['', ''], $validatedData['payment']);
            $booking->payment_method     = $validatedData['payment_method'];
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store('invoice_images', 'public');
                $booking->payment_invoice = $path;
            }
            if ($request->hasFile('file_concept')) {
                $file = $request->file('file_concept');
                $path = $file->store('concept_images', 'public');
                $booking->additional_requests = $path;
            }
            if ($request->is_multi_day == 'on') {
                $booking->booking_date_end = $request->booking_date_end;
                $booking->time_end = $request->time_end;
            }
            $booking->save();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => $id ? 'Jam berhasil diupdate.' : 'Jam berhasil disimpan.',
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => 'Failed: ' . $th->getMessage(),
            ]);
        }
    }

    public function edit(Request $request)
    {
        $id = $request->id;
        return view('dashboard.booking_request.add', compact('id'));
    }

    public function approve_store(Request $request)
    {
        $id = $request->id;
        $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
        if ($booking) {
            $booking->status = 1;
            $booking->amount = $request->amount;

            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/amount_images'), $filename);
                $booking->amount_image = 'uploads/amount_images/' . $filename;
            }

            $booking->save();

            DTLandingBooking::where('id', '!=', $booking->id)
                ->where('booking_date', $booking->booking_date)
                ->where('time_start', $booking->time_start)
                ->where('status', 0)
                ->where('deleted', 0)
                ->update(['status' => 3]);

            return response()->json(['status' => 200, 'message' => 'Permintaan Booking disetujui.']);
        } else {
            return response()->json(['status' => 200, 'message' => 'Permintaan Booking tidak ditemukan.'], 404);
        }
    }

    public function decline(Request $request)
    {
        $id = $request->id;

        $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
        if ($booking) {
            $booking->status = 2;
            $booking->save();

            return response()->json(['status' => 'success', 'message' => 'Permintaan Booking ditolak.']);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permintaan Booking tidak ditemukan.'], 404);
        }
    }

    public function indicator()
    {
        $count = DTLandingBooking::where('status', 0)
            ->where('deleted', 0)
            ->where('viewed_by_admin', 0)
            ->count();

        return response()->json(['count' => $count]);
    }

    public function whatsapp($id)
    {
        $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
        if ($booking) {
            $phone = preg_replace('/[^0-9]/', '', $booking->phone);
            if (substr($phone, 0, 1) == '0') {
                $phone = '62' . substr($phone, 1);
            } elseif (substr($phone, 0, 2) == '62') {
                // do nothing
            } elseif (substr($phone, 0, 1) != '+' && substr($phone, 0, 2) != '62') {
                $phone = '62' . $phone;
            }

            $message = "KONFIRMASI BOOKING%0A%0AThank’s for trusting us, btw permintaan booking sesi foto studio kamu sudah terkonfirmasi yaa🤗 Dengan data sebagai berikut :%0A%0ANama : " . $booking->name . "%0AGmail : " . $booking->email . "%0AInstagram : -%0AJenis layanan : " . $booking->package->name . "%0AJam booking : " . $booking->time->label . "%0ADurasi : -%0AJumlah orang yang datang : -%0A%0ALokasi studio : DUA TRANSISI%0ANusa Indah Residence, Jl. Nusa Indah Pratama No. 33%0A%0AKalau pesan ini udah sampai di kamu, harap segera payment untuk DP/Pelunasannya yaa,  maksimal 2 jam setelah pesan ini dikirim%0A%0ATotal Transfer : 299.000%0A%0AHarap mengirim bukti transfer ke rekening atas nama Vina Larasari Bank BCA 1671621196%0A%0AHave a good day";

            $whatsappUrl = "https://wa.me/" . $phone . "?text=" . $message;

            return response()->json(['whatsapp_url' => $whatsappUrl]);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Permintaan Booking tidak ditemukan.'], 404);
        }
    }

    public function markAsRead(Request $request)
    {
        $id = $request->id;
        $booking = \App\Models\DTLandingBooking::find($id);
        if ($booking) {
            $booking->is_read = 1;
            $booking->save();
            return response()->json(['success' => true]);
        }
        return response()->json(['success' => false], 404);
    }

    public function destroy(Request $request)
    {
        $id = $request->id;

        DB::beginTransaction();
        try {
            $booking = DTLandingBooking::where('id', $id)->where('deleted', 0)->first();
            if ($booking) {
                $booking->deleted = 1;
                $booking->save();
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Booking berhasil dihapus.',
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
