<?php

namespace App\Http\Controllers;

use App\Models\DTLandingTime;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TimeController extends Controller
{
    public function index()
    {
        return view('dashboard.time.index');
    }

    public function list()
    {
        $times = DTLandingTime::where('deleted', 0)->get();
        return view('dashboard.time.list', compact('times'));
    }

    public function add(Request $request)
    {
        $id = $request->id;
        $time = DTLandingTime::where('id', $id)->where('deleted', 0)->first();
        return view('dashboard.time.add', compact('time'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        DB::beginTransaction();
        try {
            $rules = [
                'time_start'          => 'required',
                'end_time'            => 'required',
                'label'               => 'nullable|string|max:255',
            ];

            $validatedData = $request->validate($rules);

            if (!$id) {
                $time = new DTLandingTime();
            } else {
                $time = DTLandingTime::where('id', $id)->where('deleted', 0)->first();
            }

            $time->time_start        = $validatedData['time_start'];
            $time->end_time          = $validatedData['end_time'];
            $time->label             = $validatedData['time_start'] . ' - ' . $validatedData['end_time'];
            $time->save();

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

    public function destroy(Request $request)
    {
        $id = $request->id;

        DB::beginTransaction();
        try {
            $time = DTLandingTime::where('id', $id)->where('deleted', 0)->first();
            if ($time) {
                $time->deleted = 1;
                $time->save();
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Jam berhasil dihapus.',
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
