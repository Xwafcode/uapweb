<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-50 font-sans min-h-screen flex flex-col">

    <nav class="bg-[#002B5B] text-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="/dashboard" class="flex items-center gap-2 font-bold text-lg hover:text-gray-300 transition">
                <span>&larr;</span> Kembali Belanja
            </a>
            <div class="flex items-center gap-4">
                <a href="/cart" class="flex items-center gap-2 bg-white/10 px-4 py-2 rounded-lg hover:bg-white/20 transition">
                    <span>🛒</span> Lihat Keranjang
                </a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 pt-28 pb-10 flex-grow flex justify-center items-start">

        <div id="loading" class="text-center mt-20">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#002B5B] mx-auto mb-4"></div>
            <p class="text-gray-500 font-semibold">Sedang mengambil data produk...</p>
        </div>

        <div id="product-content" class="hidden bg-white p-6 md:p-10 rounded-2xl shadow-xl w-full max-w-5xl flex flex-col md:flex-row gap-10 border border-gray-100">

            <div class="w-full md:w-1/2">
                <div class="aspect-square bg-gray-100 rounded-xl overflow-hidden shadow-sm relative group">
                    <img id="p-image" src="" alt="Produk" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                </div>
            </div>

            <div class="w-full md:w-1/2 flex flex-col justify-center">
                <span id="p-category" class="text-xs font-bold text-[#00AEEF] bg-blue-50 px-3 py-1 rounded-full w-fit mb-3 uppercase tracking-wider">Kategori</span>

                <h1 id="p-name" class="text-4xl font-extrabold text-[#002B5B] mb-2 leading-tight">Nama Produk</h1>
                <p id="p-price" class="text-3xl font-bold text-gray-800 mb-6 font-mono"></p>

                <div class="bg-gray-50 p-4 rounded-lg mb-6 border border-gray-100">
                    <h3 class="font-bold text-gray-700 mb-2 text-sm uppercase">Deskripsi Produk:</h3>
                    <p id="p-desc" class="text-gray-600 text-sm leading-relaxed text-justify"></p>
                </div>

                <div class="mt-auto pt-6 border-t border-gray-100">
                    <div class="flex justify-between items-center mb-4">
                        <span class="text-sm text-gray-500 font-semibold">Stok Tersedia: <span id="p-stock" class="text-black font-bold text-lg">0</span></span>
                    </div>

                    <div class="flex items-center gap-4">
                        <div class="flex items-center border border-gray-300 rounded-lg overflow-hidden w-fit shadow-sm">
                            <button onclick="updateQty(-1)" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 font-bold text-gray-600 transition">-</button>
                            <input type="number" id="qty" value="1" min="1" class="w-16 text-center py-2 font-bold outline-none bg-white" readonly>
                            <button onclick="updateQty(1)" class="px-4 py-3 bg-gray-100 hover:bg-gray-200 font-bold text-gray-600 transition">+</button>
                        </div>

                        <button onclick="addToCart()" class="flex-grow bg-[#00AEEF] text-white py-3 px-6 rounded-lg font-bold text-lg hover:bg-[#0095CC] transition shadow-lg transform active:scale-95 flex justify-center items-center gap-2">
                            <span>🛒</span> + Keranjang
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        const token = localStorage.getItem('jwt_token');

        // Ambil Slug dari URL Browser (misal: /product/beras-premium -> beras-premium)
        const currentSlug = window.location.pathname.split('/').pop();
        let currentProduct = null;

        // --- FUNGSI 1: LOAD DATA PRODUK ---
        async function loadDetail() {
            try {
                // Panggil API Detail (Public)
                const res = await fetch(`${API_URL}/products/slug/${currentSlug}`);
                const json = await res.json();

                if (!res.ok) throw new Error("Produk tidak ditemukan");

                const p = json.data;
                currentProduct = p;

                // Isi HTML dengan Data dari Database
                document.getElementById('p-image').src = p.image_url || 'https://placehold.co/600x600?text=No+Image';
                document.getElementById('p-name').innerText = p.name;
                document.getElementById('p-category').innerText = p.category;
                document.getElementById('p-desc').innerText = p.description || 'Tidak ada deskripsi.';
                document.getElementById('p-stock').innerText = p.stock;
                document.getElementById('p-price').innerText = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(p.price);

                // Tampilkan Tampilan Utama
                document.getElementById('loading').classList.add('hidden');
                document.getElementById('product-content').classList.remove('hidden');
                document.getElementById('product-content').classList.add('flex');

            } catch (error) {
                console.error(error);
                // Jika error, tampilkan pesan dan tombol kembali
                document.getElementById('loading').innerHTML = `
                    <p class="text-red-500 font-bold text-xl mb-4">Produk Tidak Ditemukan</p>
                    <a href="/dashboard" class="text-blue-600 underline">Kembali ke Dashboard</a>
                `;
            }
        }

        // --- FUNGSI 2: LOGIKA JUMLAH (+/-) ---
        function updateQty(change) {
            const input = document.getElementById('qty');
            let newVal = parseInt(input.value) + change;

            // Batasan Minimal 1
            if (newVal < 1) newVal = 1;

            // Batasan Maksimal sesuai Stok
            if (currentProduct && newVal > currentProduct.stock) {
                Swal.fire({ toast: true, position: 'top-end', icon: 'warning', title: 'Stok maksimum tercapai', showConfirmButton: false, timer: 1500 });
                return;
            }
            input.value = newVal;
        }

        // --- FUNGSI 3: MASUK KERANJANG (CART) ---
        async function addToCart() {
            // A. Cek Apakah User Sudah Login?
            if (!token) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Login Diperlukan',
                    text: 'Silakan login terlebih dahulu untuk belanja.',
                    confirmButtonText: 'Login Sekarang',
                    confirmButtonColor: '#002B5B',
                    showCancelButton: true,
                    cancelButtonText: 'Nanti Saja'
                }).then((res) => {
                    if(res.isConfirmed) window.location.href = '/login';
                });
                return;
            }

            // B. Ambil Jumlah yang Ingin Dibeli
            const qty = parseInt(document.getElementById('qty').value);

            // Tampilkan Loading
            Swal.fire({ title: 'Menyimpan...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

            try {
                // C. Kirim ke API Backend (CartController)
                const res = await fetch(`${API_URL}/cart`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`, // Wajib ada Token
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        product_id: currentProduct.id,
                        quantity: qty
                    })
                });

                const json = await res.json();

                if (res.ok) {
                    // D. Jika Berhasil
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Produk telah masuk ke keranjang.',
                        showCancelButton: true,
                        confirmButtonText: 'Lihat Keranjang',
                        confirmButtonColor: '#00AEEF',
                        cancelButtonText: 'Lanjut Belanja',
                        cancelButtonColor: '#002B5B'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '/cart'; // Pindah ke halaman keranjang
                        }
                    });
                } else {
                    // E. Jika Gagal (Misal stok habis / error server)
                    Swal.fire('Gagal', json.message || 'Terjadi kesalahan', 'error');
                }

            } catch (e) {
                Swal.fire('Error', 'Gagal menghubungi server', 'error');
            }
        }

        // Jalankan fungsi load saat halaman pertama kali dibuka
        loadDetail();
    </script>
</body>
</html>
