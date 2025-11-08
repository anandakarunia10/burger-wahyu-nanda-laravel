<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category; // Pastikan Model Category sudah dibuat
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    /**
     * Tampilkan daftar semua resource (GET /api/categories)
     */
    public function index()
    {
        // Mengambil semua data kategori dari database
        $categories = Category::all(); 
        
        // Mengembalikan respons JSON dengan data kategori
        return response()->json([
            'status' => 'success',
            'message' => 'Categories retrieved successfully',
            'data' => $categories
        ], 200);
    }

    /**
     * Simpan resource baru yang dibuat (POST /api/categories)
     */
    public function store(Request $request)
    {
        // Validasi data
        $validated = $request->validate([
            // Pastikan nama kategori wajib ada, berupa string, dan unik di tabel 'categories'
            'name' => 'required|string|max:255|unique:categories',
        ]);

        // Membuat kategori baru
        $category = Category::create($validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Category created successfully',
            'data' => $category
        ], 201); // 201 Created
    }

    /**
     * Tampilkan resource yang spesifik (GET /api/categories/{category})
     */
    public function show(Category $category)
    {
        // Menggunakan Route Model Binding: Model $category otomatis ditemukan oleh Laravel
        return response()->json([
            'status' => 'success',
            'message' => 'Category retrieved successfully',
            'data' => $category
        ], 200);
    }

    /**
     * Perbarui resource yang spesifik (PUT/PATCH /api/categories/{category})
     */
    public function update(Request $request, Category $category)
    {
        // Validasi data, mengabaikan ID kategori saat ini untuk aturan unik
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,'.$category->id,
        ]);

        // Memperbarui kategori
        $category->update($validated);
        
        return response()->json([
            'status' => 'success',
            'message' => 'Category updated successfully',
            'data' => $category
        ], 200);
    }

    /**
     * Hapus resource yang spesifik (DELETE /api/categories/{category})
     */
    public function destroy(Category $category)
    {
        // Hapus kategori
        $category->delete();
        
        return response()->json([
            'status' => 'success',
            'message' => 'Category deleted successfully'
        ], 200);
    }
}