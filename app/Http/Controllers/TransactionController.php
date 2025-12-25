<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Cart; // <--- PENTING
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    // FUNGSI CHECKOUT DARI KERANJANG
    public function checkout(Request $request)
    {
        // 1. Validasi Input Alamat & Pengiriman
        $request->validate([
            'address'        => 'required|string',
            'courier'        => 'required|string',
            'payment_method' => 'required|string',
        ]);

        // 2. Ambil Semua Item di Keranjang User
        $carts = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($carts->isEmpty()) {
            return response()->json(['message' => 'Keranjang kosong, tidak bisa checkout'], 400);
        }

        DB::beginTransaction();
        try {
            // 3. Hitung Total & Cek Stok Lagi (Untuk Keamanan)
            $totalPrice = 0;
            foreach ($carts as $item) {
                if ($item->quantity > $item->product->stock) {
                    return response()->json(['message' => "Stok {$item->product->name} tidak cukup!"], 400);
                }
                $totalPrice += $item->product->price * $item->quantity;
            }

            // 4. Buat Transaksi (Nota)
            $trx = Transaction::create([
                'invoice_code'   => 'INV-' . strtoupper(Str::random(10)),
                'user_id'        => Auth::id(),
                'total_price'    => $totalPrice,
                'address'        => $request->address,
                'courier'        => $request->courier,
                'payment_method' => $request->payment_method,
                'status'         => 'PAID', // Anggap sukses bayar
            ]);

            // 5. Pindahkan Item Keranjang ke Detail Transaksi
            foreach ($carts as $item) {
                TransactionDetail::create([
                    'transaction_id'       => $trx->id,
                    'product_id'           => $item->product_id,
                    'quantity'             => $item->quantity,
                    'price_at_transaction' => $item->product->price,
                ]);

                // Kurangi Stok
                $item->product->decrement('stock', $item->quantity);
            }

            // 6. Kosongkan Keranjang (Hapus Data Cart)
            Cart::where('user_id', Auth::id())->delete();

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Pembelian Berhasil!',
                'invoice' => $trx->invoice_code
            ], 200);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json(['message' => 'Transaksi Gagal: ' . $e->getMessage()], 500);
        }
    }

    // LIST HISTORY (Sama seperti sebelumnya)
    public function history()
    {
        $history = Transaction::with('details.product')
                    ->where('user_id', Auth::id())
                    ->orderByDesc('created_at')
                    ->get();
        return response()->json(['data' => $history]);
    }
}
