<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransactionDetail extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    // Relasi: Detail Transaksi terhubung ke Satu Produk
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }

    // Relasi: Detail Transaksi milik Satu Transaksi Induk
    public function transaction()
    {
        return $this->belongsTo(Transaction::class, 'transaction_id');
    }
}
