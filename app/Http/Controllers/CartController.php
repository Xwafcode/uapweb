<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
// use Illuminate\Support\Facades\DB; // Kita tidak perlu ini lagi karena pakai logika yang lebih aman

class CartController extends Controller {

    // 1. LIHAT KERANJANG
    public function index() {
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();
        return response()->json(['data' => $carts]);
    }

    // 2. TAMBAH KE KERANJANG (Logika Diperbaiki)
    public function store(Request $request) {
        // Validasi input
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1'
        ]);

        // Cek apakah barang ini sudah ada di keranjang user?
        $cart = Cart::where('user_id', Auth::id())
                    ->where('product_id', $request->product_id)
                    ->first();

        if ($cart) {
            // JIKA SUDAH ADA: Tambahkan jumlahnya (Increment)
            $cart->quantity += $request->quantity;
            $cart->save();
        } else {
            // JIKA BELUM ADA: Buat baru
            Cart::create([
                'user_id' => Auth::id(),
                'product_id' => $request->product_id,
                'quantity' => $request->quantity
            ]);
        }

        return response()->json(['message' => 'Masuk keranjang']);
    }

    // 3. HAPUS DARI KERANJANG
    public function destroy($id) {
        $cart = Cart::where('user_id', Auth::id())->where('id', $id)->first();

        if ($cart) {
            $cart->delete();
            return response()->json(['message' => 'Dihapus']);
        }

        return response()->json(['message' => 'Item tidak ditemukan'], 404);
    }
}
