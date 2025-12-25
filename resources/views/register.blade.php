<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">

    <div class="bg-white p-8 rounded-lg shadow-lg w-96">
        <h2 class="text-2xl font-bold mb-6 text-center text-[#002B5B]">Daftar GoGrosir</h2>

        <form id="registerForm">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nama Lengkap</label>
                <input type="text" id="name" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00AEEF]" required>
            </div>

            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input type="email" id="email" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00AEEF]" required>
            </div>

            <div class="mb-6">
                <label class="block text-gray-700 text-sm font-bold mb-2">Password</label>
                <input type="password" id="password" class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-[#00AEEF]" required>
            </div>

            <button type="submit" class="w-full bg-[#00AEEF] text-white py-2 rounded-lg hover:bg-[#0095CC] transition font-bold">
                Buat Akun
            </button>

            <p class="mt-4 text-center text-sm text-gray-600">
                Sudah punya akun? <a href="/login" class="text-[#00AEEF] font-bold hover:underline">Login di sini</a>
            </p>
        </form>
    </div>

    <script>
        document.getElementById('registerForm').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;

            Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading() });

            try {
                const response = await fetch('http://127.0.0.1:8000/api/auth/register', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ name, email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    // SUKSES REGISTER -> ARAHKAN KE LOGIN
                    Swal.fire('Berhasil!', 'Akun dibuat. Silakan Login.', 'success').then(() => {
                        window.location.href = '/login';
                    });
                } else {
                    let errorMsg = data.email ? data.email[0] : (data.password ? data.password[0] : 'Gagal Mendaftar');
                    Swal.fire('Gagal!', errorMsg, 'error');
                }
            } catch (error) {
                Swal.fire('Error!', 'Terjadi kesalahan server.', 'error');
            }
        });
    </script>
</body>
</html>
