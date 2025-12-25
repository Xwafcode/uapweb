<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Produk - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-[#002B5B] text-white shadow-md p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">GoGrosir Detail</h1>
            <a href="/dashboard" class="text-sm bg-blue-800 px-4 py-2 rounded-lg hover:bg-blue-700 transition">Kembali ke Dashboard</a>
        </div>
    </nav>

    <div class="container mx-auto px-6 py-10">
        <div id="product-detail-content" class="bg-white rounded-xl shadow-lg p-6 flex flex-col md:flex-row gap-8">
            <p class="text-center w-full text-gray-500">Memuat detail produk...</p>
        </div>
    </div>

    <div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[70] flex justify-center items-center px-4">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-2xl p-6 relative">
            <button onclick="closeCheckout()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">✕</button>

            <h2 class="text-2xl font-bold text-[#002B5B] mb-1">Pengiriman & Pembayaran</h2>
            <p class="text-sm text-gray-500 mb-6">Lengkapi data untuk pesanan kilat ini.</p>

            <form id="checkoutForm" onsubmit="processQuickCheckout(event)">
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Pengiriman</label>
                    <textarea id="address" rows="2" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Alamat lengkap..." required></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kurir</label>
                        <select id="courier" class="w-full border rounded-lg p-2 bg-white" required>
                            <option value="JNE">JNE</option>
                            <option value="J&T">J&T</option>
                            <option value="Gojek">Gojek Instant</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pembayaran</label>
                        <select id="payment" class="w-full border rounded-lg p-2 bg-white" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="COD">COD</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition shadow-lg">
                    ✅ Konfirmasi & Bayar Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        const token = localStorage.getItem('jwt_token');
        const pathSegments = window.location.pathname.split('/');
        const slug = pathSegments[pathSegments.length - 1];

        let currentProductId = null;
        let tempQty = 1; // Untuk menampung qty saat beli sekarang

        document.addEventListener('DOMContentLoaded', () => {
            if (!token) window.location.href = '/login';
            loadProductDetail();
        });

        async function loadProductDetail() {
            try {
                const res = await fetch(`${API_URL}/products/slug/${slug}`);
                const json = await res.json();
                const p = json.data;
                currentProductId = p.id;

                const container = document.getElementById('product-detail-content');
                const price = new Intl.NumberFormat('id-ID').format(p.price);

                container.innerHTML = `
                    <div class="w-full md:w-1/2">
                        <img src="${p.image_url || 'https://placehold.co/600x400'}" class="w-full rounded-lg shadow-md border bg-white">
                    </div>
                    <div class="w-full md:w-1/2 flex flex-col">
                        <span class="text-blue-500 font-bold uppercase text-xs mb-2">${p.category}</span>
                        <h2 class="text-3xl font-bold text-[#002B5B] mb-2">${p.name}</h2>
                        <p class="text-2xl text-orange-500 font-bold mb-4">Rp ${price}</p>
                        <div class="mb-4 text-sm text-gray-500 font-semibold">Stok tersedia: ${p.stock}</div>
                        <p class="text-gray-600 mb-6 leading-relaxed border-t pt-4">${p.description || 'Tidak ada deskripsi.'}</p>

                        <div class="mt-auto grid grid-cols-2 gap-4">
                             <button onclick="addToCart()" class="bg-orange-500 text-white py-4 rounded-xl font-bold hover:bg-orange-600 transition shadow-lg">
                                🛒 + Keranjang
                             </button>
                             <button onclick="buyNow()" class="bg-[#002B5B] text-white py-4 rounded-xl font-bold hover:bg-[#001F42] transition shadow-lg">
                                Beli Sekarang
                             </button>
                        </div>
                    </div>
                `;
            } catch (e) {
                document.getElementById('product-detail-content').innerHTML = '<p class="text-red-500 text-center">Gagal memuat detail produk.</p>';
            }
        }

        // FUNGSI 1: TAMBAH KE KERANJANG
        async function addToCart() {
            const { value: qty } = await Swal.fire({
                title: 'Jumlah Pesanan',
                input: 'number',
                inputValue: 1,
                inputAttributes: { min: 1 },
                showCancelButton: true
            });

            if (qty) {
                Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });
                try {
                    const res = await fetch(`${API_URL}/cart`, {
                        method: 'POST',
                        headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                        body: JSON.stringify({ product_id: currentProductId, quantity: parseInt(qty) })
                    });

                    if (res.ok) {
                        Swal.fire('Berhasil', 'Produk masuk keranjang!', 'success');
                    } else {
                        const err = await res.json();
                        Swal.fire('Gagal', err.message, 'error');
                    }
                } catch (e) { Swal.fire('Error', 'Gagal koneksi', 'error'); }
            }
        }

        // FUNGSI 2: BELI SEKARANG (MEMBUKA MODAL ALAMAT)
        async function buyNow() {
            const { value: qty } = await Swal.fire({
                title: 'Beli Sekarang',
                input: 'number',
                inputValue: 1,
                inputAttributes: { min: 1 },
                showCancelButton: true
            });

            if (qty) {
                tempQty = qty; // Simpan qty sementara
                document.getElementById('checkoutModal').classList.remove('hidden'); // Buka modal alamat
            }
        }

        function closeCheckout() {
            document.getElementById('checkoutModal').classList.add('hidden');
        }

        // FUNGSI 3: PROSES CHECKOUT KILAT
        async function processQuickCheckout(e) {
            e.preventDefault();
            Swal.fire({ title: 'Memproses Pesanan...', didOpen: () => Swal.showLoading() });

            try {
                // A. Masukkan ke Cart otomatis
                await fetch(`${API_URL}/cart`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                    body: JSON.stringify({ product_id: currentProductId, quantity: parseInt(tempQty) })
                });

                // B. Eksekusi Transaksi
                const res = await fetch(`${API_URL}/transactions`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                    body: JSON.stringify({
                        address: document.getElementById('address').value,
                        courier: document.getElementById('courier').value,
                        payment_method: document.getElementById('payment').value
                    })
                });

                if (res.ok) {
                    closeCheckout();
                    Swal.fire('Berhasil!', 'Pesanan diproses.', 'success').then(() => {
                        window.location.href = '/dashboard';
                    });
                } else {
                    Swal.fire('Gagal', 'Gagal transaksi', 'error');
                }
            } catch (error) { Swal.fire('Error', 'Server Error', 'error'); }
        }
    </script>
</body>
</html>
