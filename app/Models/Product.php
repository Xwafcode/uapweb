<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'price',
        'stock', 'category', 'image_path', 'uuid'
    ];

    // --- BAGIAN INI YANG HILANG (WAJIB ADA UNTUK GAMBAR) ---

    // 1. Beritahu Laravel untuk menyertakan 'image_url' di JSON
    protected $appends = ['image_url'];

    // 2. Buat Link Gambar Otomatis
    public function getImageUrlAttribute()
    {
        if ($this->image_path) {
            // Mengubah 'products/abc.jpg' jadi 'http://domain/storage/products/abc.jpg'
            return url('storage/' . $this->image_path);
        }
        return null;
    }
    // -------------------------------------------------------

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {
            // Tambahkan random string agar Slug unik (cegah error Duplicate Entry)
            $product->slug = Str::slug($product->name) . '-' . Str::random(5);

            if (empty($product->uuid)) {
                $product->uuid = (string) Str::uuid();
            }
        });

        static::updating(function ($product) {
            if ($product->isDirty('name')) {
                $product->slug = Str::slug($product->name) . '-' . Str::random(5);
            }
        });
    }
}
