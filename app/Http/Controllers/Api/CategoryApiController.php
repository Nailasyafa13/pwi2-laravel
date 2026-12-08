<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\CategoryProduct;
use Illuminate\Http\Request;

class CategoryApiController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Daftar kategori berhasil diambil',
            'data' => CategoryProduct::orderBy('id_category', 'asc')->get(),
        ], 200);
    }

    public function store(Request $request)
    {
        $request->validate([
            'category_name' => 'required|min:3|max:100',
            'description' => 'required',
        ]);

        $category = CategoryProduct::create([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil ditambahkan',
            'data' => $category,
        ], 201);
    }

    public function show(string $id)
    {
        $category = CategoryProduct::findOrFail($id);

        return response()->json([
            'message' => 'Detail kategori ditemukan',
            'data' => $category,
        ], 200);
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'category_name' => 'required|min:3|max:100',
            'description' => 'required',
        ]);

        $category = CategoryProduct::findOrFail($id);
        $category->update([
            'category_name' => $request->category_name,
            'description' => $request->description,
        ]);

        return response()->json([
            'message' => 'Kategori berhasil diupdate',
            'data' => $category,
        ], 200);
    }

    public function destroy(string $id)
    {
        $category = CategoryProduct::findOrFail($id);
        $category->delete();

        return response()->json([
            'message' => 'Kategori berhasil dihapus',
        ], 200);
    }
}