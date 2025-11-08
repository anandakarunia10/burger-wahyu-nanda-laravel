<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    // GET /api/products
    public function index(Request $request)
{
    // Jika request punya ?all=true → ambil semua produk
    if ($request->query('all') === 'true') {
        $products = Product::with('category')->get();

        return response()->json([
            'status' => 'success',
            'message' => 'All products retrieved successfully',
            'data' => ProductResource::collection($products)
        ]);
    }

    // Default: gunakan pagination untuk halaman admin, dsb
    $products = Product::with('category')->paginate(10);

    return ProductResource::collection($products);
}


    // POST /api/products
    public function store(Request $request)
    {
        // Validasi request
        $request->validate([
            'name' => 'required|string|max:150',
            'description' => 'nullable|string',
            'category_id' => 'required|exists:categories,category_id',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'img' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // Upload gambar
        $path = "";
        if ($request->hasFile('img')) {
            $path = $request->file('img')->store('products', 'public');
        }

        // Simpan produk
        $product = Product::create([
            'name' => $request->name,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'price' => $request->price,
            'stock' => $request->stock,
            'img' => $path,
            'slug' => Str::slug($request->name)
        ]);

        // Muat ulang dengan relasi kategori (agar frontend tahu nama kategorinya)
        $product->load('category');

        // ✅ Gunakan format respons JSON yang konsisten
        return response()->json([
            'status' => 'success',
            'message' => 'Product created successfully',
            'data' => new ProductResource($product)
        ]);
    }

    // GET /api/products/{id}
    public function show($id)
    {
        $product = Product::with('category')->findOrFail($id);
        return new ProductResource($product);
    }

    // PUT/PATCH /api/products/{id}
    public function update(Request $request, Product $product)
    {
        $validatedData = $request->validate([
            'name' => 'sometimes|required|string|max:150',
            'description' => 'nullable|string',
            'category_id' => 'sometimes|required|exists:categories,category_id',
            'price' => 'sometimes|required|numeric',
            'stock' => 'sometimes|required|integer',
            'img' => 'nullable|string'
        ]);

        if ($request->has('name')) {
            $validatedData['slug'] = Str::slug($request->name);
        }

        $product->update($validatedData);
        $product->refresh();

        return response()->json([
            'status' => 'success',
            'message' => 'Product updated successfully',
            'data' => new ProductResource($product)
        ]);
    }

    // DELETE /api/products/{id}
    public function destroy($id)
    {
        $product = Product::find($id);

        if ($product) {
            $product->delete();
            return response()->json(['status' => 'success', 'message' => 'Product deleted successfully']);
        }

        return response()->json(['status' => 'error', 'message' => 'Product not found'], 404);
    }
}
