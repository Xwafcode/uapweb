<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-[#002B5B]">Login GoGrosir</h2>

        <form id="loginForm">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00AEEF]" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00AEEF]" required>
            </div>

            <button type="submit" class="w-full bg-[#00AEEF] text-white py-2 rounded-lg hover:bg-[#0095CC] transition font-bold">
                Masuk
            </button>

            <p class="mt-4 text-center text-sm text-gray-600">
                Belum punya akun? <a href="/register" class="text-[#00AEEF] font-bold hover:underline">Daftar di sini</a>
            </p>
        </form>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            // Tampilkan Loading
            Swal.fire({
                title: 'Sedang Masuk...',
                allowOutsideClick: false,
                didOpen: () => Swal.showLoading()
            });

            try {
                // 1. Request Login ke API
                const response = await fetch('http://127.0.0.1:8000/api/auth/login', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    // Simpan Token
                    localStorage.setItem('jwt_token', data.access_token);

                    // 2. Cek Siapa yang Login (Admin atau User?)
                    // Kita request ke endpoint /me menggunakan token tadi
                    const userResponse = await fetch('http://127.0.0.1:8000/api/auth/me', {
                        headers: {
                            'Authorization': `Bearer ${data.access_token}`,
                            'Content-Type': 'application/json'
                        }
                    });

                    const userData = await userResponse.json();

                    // Tutup Loading
                    Swal.close();

                    // 3. Logika Redirect Berdasarkan Role
                    if (userData.role === 'admin') {
                        // Jika Admin -> Ke Halaman Admin
                        Swal.fire({
                            icon: 'success',
                            title: 'Selamat Datang Admin!',
                            text: 'Mengalihkan ke Dashboard Admin...',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '/admin';
                        });
                    } else {
                        // Jika User Biasa -> Ke Dashboard Member
                        Swal.fire({
                            icon: 'success',
                            title: 'Login Berhasil!',
                            text: 'Selamat berbelanja...',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            window.location.href = '/dashboard';
                        });
                    }

                } else {
                    // Jika Password Salah / Email Salah
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Masuk',
                        text: data.error || 'Email atau Password salah',
                    });
                }
            } catch (error) {
                console.error(error);
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Terjadi kesalahan pada server atau koneksi.',
                });
            }
        });
    </script>
</body>
</html>
