<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>GoGrosir - Grosir Serba Ada</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="font-sans bg-white text-gray-800">

  <header class="bg-[#002B5B] text-white sticky top-0 z-50 shadow">
    <div class="container mx-auto flex justify-between items-center py-4 px-6">
      <h1 class="text-2xl font-bold">GoGrosir</h1>

      <nav class="space-x-6 font-medium hidden md:flex">
        <a href="#hero" class="hover:text-[#00AEEF]">Home</a>
        <a href="#kategori" class="hover:text-[#00AEEF]">Kategori</a>
        <a href="#promo" class="hover:text-[#00AEEF]">Promo</a>
        <a href="#testimoni" class="hover:text-[#00AEEF]">Testimoni</a>
        <a href="#kontak" class="hover:text-[#00AEEF]">Kontak</a>
      </nav>

      <div class="flex items-center gap-3">
        <div id="authButtons" class="hidden md:flex gap-3">
            <a href="/login" class="bg-white text-[#002B5B] font-semibold px-4 py-2 rounded-lg hover:bg-gray-100 transition">Masuk</a>
            <a href="/register" class="bg-[#00AEEF] text-white font-semibold px-4 py-2 rounded-lg hover:bg-[#0095CC] transition">Daftar</a>
        </div>

        <button id="menuBtn" class="md:hidden text-2xl">☰</button>
      </div>
    </div>

    <div id="mobileMenu" class="hidden flex-col bg-[#002B5B] text-white px-6 pb-4 space-y-3 md:hidden">
      <a href="#hero" class="block hover:text-[#00AEEF]">Home</a>
      <a href="#kategori" class="block hover:text-[#00AEEF]">Kategori</a>
      <a href="/login" class="block bg-[#00AEEF] text-center py-2 rounded-lg font-semibold">Masuk / Daftar</a>
    </div>
  </header>

  <section id="hero" class="min-h-screen flex items-center bg-gray-50">
    <div class="container mx-auto px-6 flex flex-col-reverse md:flex-row items-center">
      <div class="w-full md:w-1/2 flex flex-col justify-center py-10 space-y-6 text-center md:text-left">
        <h2 class="text-4xl md:text-5xl font-extrabold text-[#002B5B] leading-tight">
          Solusi Grosir Serba Ada <br class="hidden md:block"> untuk Bisnis & Rumah Tangga
        </h2>
        <p class="text-lg text-gray-600">
          Dapatkan bahan makanan, perlengkapan HOREKA, hingga produk ibu & anak dengan harga kompetitif langsung dari sumbernya.
        </p>
        <div>
          <a href="#kategori" class="inline-block bg-[#00AEEF] text-white font-semibold px-8 py-3 rounded-lg shadow hover:bg-[#0095CC] transition">
            Lihat Produk
          </a>
        </div>
      </div>
      <<div class="w-full md:w-1/2 flex justify-center">
    <img src="build/assets/HOME1.png"
         alt="Grosir Ilustrasi"
         class="w-full max-w-2xl rounded-lg">
</div>
      </div>
    </div>
  </section>

  <section id="kategori" class="py-20 bg-white">
    <div class="container mx-auto px-6">

      <h3 class="text-4xl font-bold text-[#002B5B] text-center mb-12">Kategori Produk</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-10 mb-20">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:scale-105">
           <img src="build/assets/HOREKA.jpg" class="w-full h-56 object-cover">
           <div class="p-6 text-center">
             <h4 class="font-bold text-lg text-[#002B5B]">Horeka</h4>
             <p class="text-gray-600 text-sm mt-2">Bahan baku premium untuk bisnis kuliner Anda.</p>
           </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:scale-105">
           <img src="build/assets/IBUANAK.jpg" class="w-full h-56 object-cover">
           <div class="p-6 text-center">
             <h4 class="font-bold text-lg text-[#002B5B]">Ibu & Anak</h4>
             <p class="text-gray-600 text-sm mt-2">Perlengkapan bayi dan nutrisi terbaik.</p>
           </div>
        </div>
        <div class="bg-white rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition transform hover:scale-105">
           <img src="build/assets/ALATTULIS.jpg" class="w-full h-56 object-cover">
           <div class="p-6 text-center">
             <h4 class="font-bold text-lg text-[#002B5B]">Alat Tulis</h4>
             <p class="text-gray-600 text-sm mt-2">Kebutuhan kantor dan sekolah lengkap.</p>
           </div>
        </div>
      </div>

      <div id="produk-section">
        <h3 class="text-3xl font-bold text-[#002B5B] text-center mb-10">
            🔥 Produk Populer (wowo store)
        </h3>

        <div id="produkContainer" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <div class="col-span-full text-center py-10">
                <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-[#00AEEF] mx-auto"></div>
                <p class="mt-4 text-gray-500">Mengambil data produk dari server...</p>
            </div>
        </div>
      </div>

    </div>
  </section>

  <section id="promo" class="py-20 bg-gray-50">
    <div class="container mx-auto px-6 text-center">
      <h3 class="text-4xl font-bold text-[#002B5B] mb-12">Kenapa Pilih GoGrosir?</h3>
      <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
        <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
            <span class="text-5xl">🛒</span>
            <h4 class="font-bold mt-4 mb-2">Lengkap</h4>
            <p class="text-gray-600">Semua kebutuhan dalam satu aplikasi.</p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
            <span class="text-5xl">💰</span>
            <h4 class="font-bold mt-4 mb-2">Murah</h4>
            <p class="text-gray-600">Harga grosir langsung dari distributor.</p>
        </div>
        <div class="bg-white p-8 rounded-xl shadow hover:-translate-y-2 transition">
            <span class="text-5xl">🚀</span>
            <h4 class="font-bold mt-4 mb-2">Cepat</h4>
            <p class="text-gray-600">Pengiriman instan ke lokasi Anda.</p>
        </div>
      </div>
    </div>
  </section>

  <footer class="bg-[#002B5B] text-white text-center py-6">
    <p>&copy; 2025 GoGrosir. Developed with Laravel & Tailwind.</p>
  </footer>

  <script>
    const API_URL = 'http://127.0.0.1:8000/api';
    const token = localStorage.getItem('jwt_token');

    // 1. Logic Navigasi (Cek Login)
    function checkAuth() {
        const authContainer = document.getElementById('authButtons');
        const mobileMenu = document.getElementById('mobileMenu');

        if (token) {
            // Jika sudah Login: Tampilkan Tombol Dashboard & Logout
            authContainer.innerHTML = `
                <a href="/dashboard" class="bg-green-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-600 transition">Dashboard</a>
                <button onclick="logout()" class="bg-red-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-red-600 transition">Logout</button>
            `;
        } else {
            // Jika Belum Login: Tampilkan Tombol Masuk
            authContainer.innerHTML = `
                <a href="/login" class="text-white hover:text-[#00AEEF] px-4 py-2">Masuk</a>
                <a href="/login" class="bg-[#00AEEF] text-white font-semibold px-4 py-2 rounded-lg hover:bg-[#0095CC] transition">Daftar</a>
            `;
        }
    }

    // 2. Fetch Data Produk dari API
    async function loadProducts() {
        try {
            const res = await fetch(`${API_URL}/products`);
            const json = await res.json();

            const container = document.getElementById('produkContainer');
            container.innerHTML = ''; // Kosongkan loading

            if (json.data.data.length === 0) {
                container.innerHTML = '<p class="col-span-full text-center text-gray-500">Belum ada produk.</p>';
                return;
            }

            json.data.data.forEach(p => {
                const image = p.image_url ? p.image_url : 'https://placehold.co/400x300?text=No+Image';
                const price = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(p.price);

            // Gunakan template literal dengan hati-hati agar tidak merusak HTML jika ada tanda kutip
                container.innerHTML += `
                    <div onclick="handleProductAction(${p.id}, '${p.slug}')" class="bg-white rounded-xl shadow-md overflow-hidden hover:shadow-xl transition flex flex-col h-full cursor-pointer group">
                        <div class="h-48 overflow-hidden bg-gray-100">
                            <img src="${image}" alt="${p.name}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                        </div>
                        <div class="p-5 flex flex-col flex-grow">
                            <div class="flex justify-between items-start mb-2">
                                <span class="text-xs font-bold text-[#00AEEF] bg-blue-50 px-2 py-1 rounded uppercase tracking-wide">${p.category}</span>
                                <span class="text-xs text-gray-400">Stok: ${p.stock}</span>
                            </div>
                            <h4 class="font-bold text-lg text-gray-800 mb-1 leading-tight">${p.name}</h4>
                            <p class="text-gray-500 text-sm line-clamp-2 mb-4 flex-grow">${p.description || 'Tidak ada deskripsi'}</p>

                            <div class="mt-auto pt-4 border-t border-gray-100">
                                <div class="flex justify-between items-center mb-3">
                                    <span class="font-bold text-xl text-[#002B5B]">${price}</span>
                                </div>
                                <button class="w-full bg-[#00AEEF] text-white font-bold py-2 rounded-lg hover:bg-[#0095CC] transition transform active:scale-95 shadow-md">
                                    Lihat Detail
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });

        } catch (error) {
            console.error('Gagal ambil data:', error);
            document.getElementById('produkContainer').innerHTML = '<p class="col-span-full text-center text-red-500">Gagal memuat produk.</p>';
        }
    }

    function handleProductAction(productId, slug) {
        if (!token) {
            Swal.fire({
                icon: 'warning',
                title: 'Akses Terbatas',
                text: 'Silakan login terlebih dahulu untuk melihat detail atau membeli produk!',
                showCancelButton: true,
                confirmButtonColor: '#002B5B',
                confirmButtonText: 'Masuk Sekarang',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = '/login';
                }
            });
            return;
        }
        window.location.href = `/dashboard/${slug}`;
    }

    // 3. Fungsi Beli (Logic Transaksi)
    async function buyProduct(productId) {
        // Cek Auth
        if (!token) {
            Swal.fire({
                icon: 'warning',
                title: 'Belum Login',
                text: 'Silakan login terlebih dahulu untuk belanja!',
                confirmButtonText: 'Login Sekarang',
                confirmButtonColor: '#002B5B'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = '/login';
            });
            return;
        }

        // Konfirmasi Beli
        const { value: quantity } = await Swal.fire({
            title: 'Mau beli berapa?',
            icon: 'question',
            input: 'number',
            inputLabel: 'Jumlah Quantity',
            inputValue: 1,
            inputAttributes: { min: 1 },
            showCancelButton: true,
            confirmButtonColor: '#00AEEF',
            confirmButtonText: 'Beli Sekarang'
        });

        if (quantity) {
            try {
                // Tampilkan Loading
                Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading() });

                const res = await fetch(`${API_URL}/transactions`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ product_id: productId, quantity: parseInt(quantity) })
                });

                const json = await res.json();

                if (res.ok) {
                    Swal.fire('Berhasil!', 'Transaksi sukses. Cek Dashboard untuk detail.', 'success');
                    loadProducts(); // Refresh stok
                } else {
                    Swal.fire('Gagal!', json.message || 'Stok tidak cukup', 'error');
                }
            } catch (err) {
                Swal.fire('Error', 'Terjadi kesalahan koneksi', 'error');
            }
        }
    }

    // 4. Fungsi Logout
    function logout() {
        localStorage.removeItem('jwt_token');
        window.location.reload();
    }

    // 5. Mobile Menu Toggle
    document.getElementById('menuBtn').addEventListener('click', () => {
        const menu = document.getElementById('mobileMenu');
        menu.classList.toggle('hidden');
        menu.classList.toggle('flex');
    });

    // Jalankan saat halaman load
    document.addEventListener('DOMContentLoaded', () => {
        checkAuth();
        loadProducts();
    });
  </script>
</body>
</html>
