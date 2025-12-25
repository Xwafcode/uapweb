<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;

class ProductController extends Controller
{
    // 1. LIST PRODUK (READ ALL)
    public function index(Request $request)
    {
        $limit   = $request->input('limit', 100);
        $search  = $request->input('search');
        $sortBy  = $request->input('sortBy', 'created_at');
        $orderBy = $request->input('orderBy', 'desc');

        $query = Product::query();

        if ($search) {
            $query->where('name', 'like', "%{$search}%");
        }

        $query->orderBy($sortBy, $orderBy);

        $products = $query->paginate($limit);

        return response()->json([
            'status'  => 'success',
            'message' => 'List Data Products',
            'data'    => $products
        ], 200);
    }

    // 2. DETAIL PRODUK BY ID (READ ONE)
    public function show($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $product
        ], 200);
    }

    // --- TAMBAHAN PENTING UNTUK HALAMAN DETAIL ---
    // 2b. DETAIL PRODUK BY SLUG (Untuk URL Cantik)
    public function showBySlug($slug)
    {
        $product = Product::where('slug', $slug)->first();

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        return response()->json([
            'status' => 'success',
            'data'   => $product
        ], 200);
    }

    // 3. TAMBAH PRODUK (CREATE)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'category'    => 'required|string',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        $data = $validator->validated();

        // Handle Upload Gambar
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            // Gunakan hashName() agar nama file aman dan unik
            $path = $file->storeAs('products', $file->hashName(), 'public');
            $data['image_path'] = $path;
        }

        // Simpan ke database (UUID & Slug otomatis dibuat di Model)
        $product = Product::create($data);

        return response()->json([
            'status'  => 'success',
            'message' => 'Product created successfully',
            'data'    => $product
        ], 201);
    }

    // 4. UPDATE PRODUK (EDIT)
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        // Validasi
        $validator = Validator::make($request->all(), [
            'name'        => 'required|string|max:255',
            'price'       => 'required|numeric',
            'stock'       => 'required|integer',
            'category'    => 'required|string',
            'description' => 'nullable|string',
            'image'       => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'error',
                'message' => $validator->errors()->first()
            ], 422);
        }

        // Siapkan data update (selain gambar)
        $dataToUpdate = [
            'name'        => $request->name,
            'price'       => $request->price,
            'stock'       => $request->stock,
            'category'    => $request->category,
            'description' => $request->description,
        ];

        // LOGIKA GAMBAR: Hanya ubah jika ada file baru
        if ($request->hasFile('image')) {
            // Hapus gambar lama
            if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
                Storage::disk('public')->delete($product->image_path);
            }

            // Upload gambar baru
            $file = $request->file('image');
            $path = $file->storeAs('products', $file->hashName(), 'public');

            $dataToUpdate['image_path'] = $path;
        }

        $product->update($dataToUpdate);

        return response()->json([
            'status'  => 'success',
            'message' => 'Product updated successfully',
            'data'    => $product
        ], 200);
    }

    // 5. HAPUS PRODUK (DELETE)
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Product not found'], 404);
        }

        // Hapus file gambar dari storage
        if ($product->image_path && Storage::disk('public')->exists($product->image_path)) {
            Storage::disk('public')->delete($product->image_path);
        }

        $product->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Product deleted successfully'
        ], 200);
    }


}
