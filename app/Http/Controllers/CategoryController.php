<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DTCategory;
use Illuminate\Support\Facades\DB;

class CategoryController extends Controller
{
    public function index()
    {
        return view('dashboard.category.index');
    }

    public function list()
    {
        $categories = DTCategory::where('deleted', 0)->get();
        return view('dashboard.category.list', compact('categories'));
    }

    public function add(Request $request)
    {
        $id = $request->id;
        $category = DTCategory::where('id', $id)->where('deleted', 0)->first();
        return view('dashboard.category.add', compact('category'));
    }

    public function store(Request $request)
    {
        $id = $request->id;

        DB::beginTransaction();
        try {
            $rules = [
                'name'          => 'required|string|max:255',
            ];

            $validatedData = $request->validate($rules);

            if (!$id) {
                $category = new DTCategory();
            } else {
                $category = DTCategory::where('id', $id)->where('deleted', 0)->first();
            }

            $category->name          = $validatedData['name'];
            $category->save();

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
            $category = DTCategory::where('id', $id)->where('deleted', 0)->first();
            $category->deleted = 1;
            $category->save();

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
}
