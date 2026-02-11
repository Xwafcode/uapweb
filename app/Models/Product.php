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


    protected $appends = ['image_url'];


    public function getImageUrlAttribute()
    {
        if ($this->image_path) {

            return url('storage/' . $this->image_path);
        }
        return null;
    }
    

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($product) {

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
