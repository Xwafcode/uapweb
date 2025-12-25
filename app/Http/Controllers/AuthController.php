<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use PHPOpenSourceSaver\JWTAuth\JWTGuard;
use Illuminate\Support\Str; // <--- WAJIB: Import ini agar UUID jalan

class AuthController extends Controller
{
    protected function guard(): JWTGuard
    {
        return Auth::guard('api');
    }

    public function register(Request $request)
    {
        // 1. Validasi
        $validator = Validator::make($request->all(), [
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return response()->json($validator->errors(), 422);
        }

        // 2. Buat User (Dengan Penanganan Error & Pengisian Manual)
        try {
            $user = User::create([
                'name'      => $request->name,
                'email'     => $request->email,
                'password'  => bcrypt($request->password),

                // --- BAGIAN INI YANG KURANG TADI ---
                'uuid'      => (string) Str::uuid(), // Generate UUID
                'slug'      => Str::slug($request->name) . '-' . Str::random(5), // Generate Slug
                'role'      => 'user', // Set default role
                // -----------------------------------
            ]);

            return response()->json([
                'message' => 'User successfully registered',
                'user' => $user,
            ], 201);

        } catch (\Exception $e) {
            // Jika masih error, ini akan memberitahu detailnya (bukan cuma 'Server Error')
            return response()->json([
                'message' => 'Gagal Register',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function login()
    {
        $credentials = request(['email', 'password']);

        if (! $token = $this->guard()->attempt($credentials)) {
            return response()->json(['error' => 'Unauthorized'], 401);
        }

        return $this->respondWithToken($token);
    }

    public function me()
    {
        return response()->json($this->guard()->user());
    }

    public function logout()
    {
        $this->guard()->logout();

        return response()->json(['message' => 'Successfully logged out']);
    }

    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $this->guard()->factory()->getTTL() * 60,
        ]);
    }
}
