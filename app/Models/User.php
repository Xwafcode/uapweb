<?php

namespace App\Models;

// Import Library Penting
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject;
use Illuminate\Support\Str; // <--- INI WAJIB ADA! Kalau hilang, server error.

class User extends Authenticatable implements JWTSubject
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // Pastikan ini ada
        'uuid', // Pastikan ini ada
        'slug', // Pastikan ini ada
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    // --- JWT Methods ---
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }

    // --- LOGIKA OTOMATIS SAAT REGISTER ---
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($user) {
            // Kode ini berjalan otomatis saat Register
            $user->uuid = (string) Str::uuid(); // Membuat kode unik
            $user->slug = Str::slug($user->name) . '-' . Str::random(5); // Membuat slug

            // Set default role jika kosong
            if (empty($user->role)) {
                $user->role = 'user';
            }
        });
    }
}
