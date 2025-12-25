<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    // 1. LIHAT ISI KERANJANG
    public function index()
    {
        // Ambil data cart milik user yang sedang login
        // 'with' digunakan untuk mengambil detail produk (nama, gambar, harga) sekaligus
        $carts = Cart::with('product')
                    ->where('user_id', Auth::id())
                    ->orderByDesc('created_at')
                    ->get();

        return response()->json([
            'status' => 'success',
            'data'   => $carts
        ]);
    }

    // 2. TAMBAH KE KERANJANG
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1'
        ]);

        $productId = $request->product_id;
        $qty       = $request->quantity;
        $userId    = Auth::id();

        // Cek Stok Produk Dulu
        $product = Product::find($productId);
        if ($product->stock < $qty) {
            return response()->json(['message' => 'Stok tidak mencukupi'], 400);
        }

        // Cek: Apakah produk ini SUDAH ADA di keranjang user?
        $existingCart = Cart::where('user_id', $userId)
                            ->where('product_id', $productId)
                            ->first();

        if ($existingCart) {
            // A. JIKA SUDAH ADA: Update jumlahnya saja
            $existingCart->quantity += $qty;
            $existingCart->save();
        } else {
            // B. JIKA BELUM ADA: Buat baris baru
            Cart::create([
                'user_id'    => $userId,
                'product_id' => $productId,
                'quantity'   => $qty
            ]);
        }

        return response()->json([
            'status'  => 'success',
            'message' => 'Produk berhasil masuk keranjang'
        ], 201);
    }

    // 3. HAPUS ITEM DARI KERANJANG
    public function destroy($id)
    {
        $cart = Cart::where('user_id', Auth::id())->where('id', $id)->first();

        if (!$cart) {
            return response()->json(['message' => 'Item tidak ditemukan'], 404);
        }

        $cart->delete();

        return response()->json([
            'status'  => 'success',
            'message' => 'Item dihapus dari keranjang'
        ]);
    }
}
