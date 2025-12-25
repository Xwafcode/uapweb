<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Product; // <--- Tambahkan Model Product
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    // FUNGSI BELI LANGSUNG (DIRECT BUY)
    // Menerima input: product_id, quantity
    public function checkout(Request $request)
    {
        // 1. Validasi Input dari Javascript
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        DB::beginTransaction();
        try {
            // 2. Ambil Data Produk & User
            $user = Auth::user();
            $product = Product::find($request->product_id);
            $qty = $request->quantity;

            // 3. Cek Stok
            if ($qty > $product->stock) {
                return response()->json(['message' => "Stok {$product->name} tidak mencukupi (Sisa: {$product->stock})"], 400);
            }

            // 4. Hitung Total
            $totalPrice = $product->price * $qty;

            // 5. Buat Header Transaksi
            // Karena di JS belum ada form alamat, kita isi default dulu
            $trx = Transaction::create([
                'invoice_code'   => 'INV-' . strtoupper(Str::random(10)),
                'user_id'        => $user->id,
                'total_price'    => $totalPrice,
                'address'        => 'Alamat Default User', // Nanti bisa diupdate
                'courier'        => 'JNE Regular',         // Default
                'payment_method' => 'Transfer Bank',       // Default
                'status'         => 'PAID',                // Langsung lunas
            ]);

            // 6. Simpan Detail Barang
            TransactionDetail::create([
                'transaction_id'       => $trx->id,
                'product_id'           => $product->id,
                'quantity'             => $qty,
                'price_at_transaction' => $product->price,
            ]);

            // 7. Kurangi Stok Produk
            $product->decrement('stock', $qty);

            DB::commit(); // Simpan Permanen

            return response()->json([
                'status'  => 'success',
                'message' => 'Pembelian Berhasil!',
                'invoice' => $trx->invoice_code
            ], 200);

        } catch (\Exception $e) {
            DB::rollback(); // Batalkan jika error
            return response()->json(['message' => 'Transaksi Gagal: ' . $e->getMessage()], 500);
        }
    }

    // LIST HISTORY TRANSAKSI
    public function history()
    {
        $history = Transaction::with('details.product')
                    ->where('user_id', Auth::id())
                    ->orderByDesc('created_at')
                    ->get();

        return response()->json(['data' => $history]);
    }
}
