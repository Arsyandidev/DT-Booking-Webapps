<?php

namespace App\Http\Controllers;

use App\Models\DTCategory;
use App\Models\DTLandingPackage;
use App\Models\DTLandingPackageFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        return view('dashboard.service.index');
    }

    public function list()
    {
        $services = DTLandingPackage::where('deleted', 0)->with('category')->get();
        return view('dashboard.service.list', compact('services'));
    }

    public function add(Request $request)
    {
        $id = $request->id;
        $categories = DTCategory::where('deleted', 0)->get();
        $service = DTLandingPackage::where('id', $id)->where('deleted', 0)->first();
        return view('dashboard.service.add', compact('id', 'categories', 'service'));
    }

    public function store(Request $request)
    {
        $id = $request->id;
        $features = $request->features;

        DB::beginTransaction();
        try {
            $rules = [
                'category_id'   => 'required|integer',
                'name'          => 'required|string|max:255',
                'desc'   => 'nullable|string'
            ];

            $validatedData = $request->validate($rules);

            if (!$id) {
                $service = new DTLandingPackage();
            } else {
                $service = DTLandingPackage::where('id', $id)->where('deleted', 0)->first();
            }

            $service->category_id   = $validatedData['category_id'];
            $service->name          = $validatedData['name'];
            $service->slug         = Str::slug($validatedData['name'], '-');
            $service->desc   = $validatedData['desc'];
            if ($request->hasFile('file')) {
                $file = $request->file('file');
                $path = $file->store('public/service_covers');
                $service->image_path = basename($path);
            }
            $service->save();

            foreach ($features as $index => $value) {
                DTLandingPackageFeature::updateOrCreate(
                    [
                        'package_id' => $service->id,
                        'name' => $value
                    ],
                    [
                        'package_id' => $service->id,
                        'name' => $value
                    ]
                );
            }

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => $id ? 'Category berhasil diupdate.' : 'Category berhasil disimpan.',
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
            $service = DTLandingPackage::where('id', $id)->first();
            $service->deleted = 1;
            $service->save();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Layanan berhasil dihapus.',
            ]);

        } catch (\Throwable $th) {
            DB::rollBack();
            return response()->json([
                'status'  => 500,
                'message' => 'Failed: ' . $th->getMessage(),
            ]);
        }
    }

    public function destroy_features(Request $request)
    {
        $id = $request->id;

        DB::beginTransaction();
        try {
            $feature = DTLandingPackageFeature::where('id', $id)->first();
            $feature->deleted = 1;
            $feature->save();

            DB::commit();

            return response()->json([
                'status'  => 200,
                'message' => 'Fitur layanan berhasil dihapus.',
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
