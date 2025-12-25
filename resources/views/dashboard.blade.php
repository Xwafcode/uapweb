<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-[#002B5B] text-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-wide">GoGrosir Dashboard</h1>
            <div class="flex items-center gap-4">

                <button onclick="openCart()" class="relative p-2 hover:bg-blue-800 rounded-full transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                </button>

                <span id="userName" class="hidden md:block text-sm bg-blue-800 px-3 py-1 rounded-full">Loading...</span>
                <button onclick="logout()" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-semibold transition shadow-md">
                    Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 pt-24 pb-10">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <div class="lg:col-span-2">
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200">
                    <h2 class="text-2xl font-bold text-[#002B5B] mb-6 flex items-center">
                        📦 Katalog Produk
                    </h2>
                    <div id="product-list" class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        <p class="text-center col-span-full py-10 text-gray-500">Memuat produk...</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-1">
                <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-200 sticky top-24">
                    <h2 class="text-xl font-bold text-[#002B5B] mb-4 border-b pb-2">
                        📜 Riwayat Belanja
                    </h2>
                    <div class="overflow-y-auto max-h-[500px] pr-2" id="transaction-list">
                        <p class="text-center text-gray-400 text-sm py-4">Memuat riwayat...</p>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div id="cartModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[60] flex justify-end transition-opacity duration-300">
        <div class="bg-white w-full max-w-md h-full shadow-2xl flex flex-col transform transition-transform duration-300 translate-x-full" id="cartPanel">

            <div class="p-5 border-b flex justify-between items-center bg-[#002B5B] text-white">
                <h2 class="text-lg font-bold flex items-center gap-2">🛒 Keranjang Belanja</h2>
                <button onclick="closeCart()" class="text-white hover:text-gray-300">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div id="cartItems" class="flex-grow overflow-y-auto p-5 space-y-4">
                <p class="text-center text-gray-500 mt-10">Memuat keranjang...</p>
            </div>

            <div class="p-5 border-t bg-gray-50">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600">Total Harga:</span>
                    <span id="cartTotal" class="text-xl font-bold text-[#00AEEF]">Rp 0</span>
                </div>
                <button onclick="goToCheckout()" class="w-full bg-orange-500 text-white py-3 rounded-lg font-bold hover:bg-orange-600 transition shadow-lg">
                    Checkout Sekarang →
                </button>
            </div>

        </div>
    </div>

<div id="checkoutModal" class="fixed inset-0 bg-black bg-opacity-50 hidden z-[70] flex justify-center items-center px-4">
        <div class="bg-white w-full max-w-lg rounded-xl shadow-2xl p-6 relative animate-fade-in-up">

            <button onclick="closeCheckout()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600">✕</button>

            <h2 class="text-2xl font-bold text-[#002B5B] mb-1">Pengiriman & Pembayaran</h2>
            <p class="text-sm text-gray-500 mb-6">Lengkapi data untuk menyelesaikan pesanan.</p>

            <form id="checkoutForm" onsubmit="processCheckout(event)">
                <div class="mb-4">
                    <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Pengiriman</label>
                    <textarea id="address" rows="2" class="w-full border rounded-lg p-2 focus:ring focus:ring-blue-200" placeholder="Jalan, Nomor Rumah, Kota..." required></textarea>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-6">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kurir</label>
                        <select id="courier" class="w-full border rounded-lg p-2 bg-white" required>
                            <option value="JNE">JNE</option>
                            <option value="J&T">J&T</option>
                            <option value="SiCepat">SiCepat</option>
                            <option value="Gojek">Gojek Instant</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">Pembayaran</label>
                        <select id="payment" class="w-full border rounded-lg p-2 bg-white" required>
                            <option value="Transfer Bank">Transfer Bank</option>
                            <option value="COD">COD (Bayar Ditempat)</option>
                            <option value="E-Wallet">E-Wallet (Ovo/Dana)</option>
                        </select>
                    </div>
                </div>

                <button type="submit" class="w-full bg-green-600 text-white py-3 rounded-lg font-bold hover:bg-green-700 transition shadow-lg flex justify-center items-center gap-2">
                    ✅ Bayar Sekarang
                </button>
            </form>
        </div>
    </div>

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        const token = localStorage.getItem('jwt_token');

        // 1. CEK AUTH
        if (!token) window.location.href = '/login';

        // 2. LOAD DATA
        document.addEventListener('DOMContentLoaded', () => {
            getProfile();
            getProducts();
            getHistory(); // Load history juga
        });

        // --- AUTH & PROFIL ---
        async function getProfile() {
            try {
                const res = await fetch(`${API_URL}/auth/me`, { headers: { 'Authorization': `Bearer ${token}` } });
                if (!res.ok) throw new Error('Token expired');
                const data = await res.json();
                document.getElementById('userName').innerText = `Halo, ${data.name}`;
            } catch (error) { logout(); }
        }

        function logout() {
            localStorage.removeItem('jwt_token');
            window.location.href = '/login';
        }

        // --- KATALOG PRODUK ---
        async function getProducts() {
            try {
                const res = await fetch(`${API_URL}/products`);
                const json = await res.json();
                const container = document.getElementById('product-list');
                container.innerHTML = '';

                if (!json.data || !json.data.data) return;

                json.data.data.forEach(p => {
                    const img = p.image_url ? p.image_url : 'https://placehold.co/400x300?text=No+Image';
                    const price = new Intl.NumberFormat('id-ID').format(p.price);

                    container.innerHTML += `
                        <div class="border rounded-lg p-4 hover:shadow-lg transition bg-white flex flex-col">
                            <img src="${img}" class="w-full h-40 object-cover rounded-md mb-3 bg-gray-100">
                            <h3 class="font-bold text-lg text-gray-800 leading-tight mb-1 line-clamp-1">${p.name}</h3>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded font-bold">${p.category}</span>
                                <span class="text-xs text-gray-500">Stok: ${p.stock}</span>
                            </div>
                            <p class="text-[#00AEEF] font-bold text-xl mb-4">Rp ${price}</p>
                            <button onclick="addToCartConfirm(${p.id}, '${p.name}')" class="mt-auto w-full bg-orange-500 text-white py-2 rounded-lg font-semibold hover:bg-orange-600 transition flex justify-center items-center gap-2">
                                🛒 Masuk Keranjang
                            </button>
                        </div>
                    `;
                });
            } catch (e) { console.error("Gagal load produk"); }
        }

        // --- HISTORY ---
        async function getHistory() {
            try {
                const res = await fetch(`${API_URL}/history`, { headers: { 'Authorization': `Bearer ${token}` } });
                const json = await res.json();
                const container = document.getElementById('transaction-list');
                container.innerHTML = '';

                if (!json.data || json.data.length === 0) {
                    container.innerHTML = '<p class="text-center text-gray-400 text-sm py-4">Belum ada transaksi.</p>';
                    return;
                }

                json.data.forEach(t => {
                    const total = new Intl.NumberFormat('id-ID').format(t.total_price);
                    let itemsHtml = '';
                    if (t.details) {
                        t.details.forEach(d => {
                            const nama = d.product ? d.product.name : 'Produk Dihapus';
                            itemsHtml += `<div class="flex justify-between text-xs mt-1"><span class="text-gray-700 w-2/3 truncate">${nama}</span><span class="text-gray-500">x${d.quantity}</span></div>`;
                        });
                    }
                    container.innerHTML += `
                        <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 hover:bg-gray-50 p-2 rounded">
                            <div class="flex justify-between mb-1"><span class="text-[10px] bg-gray-200 px-2 rounded">${t.invoice_code}</span><span class="text-[10px] text-green-600 font-bold">${t.status}</span></div>
                            ${itemsHtml}
                            <div class="text-right mt-2 text-sm font-bold text-[#00AEEF]">Rp ${total}</div>
                        </div>`;
                });
            } catch (e) { console.error("Gagal load history"); }
        }

        // --- CART LOGIC (INI YANG PENTING) ---

        // 1. Tambah ke Cart
        async function addToCartConfirm(id, name) {
            const { value: qty } = await Swal.fire({
                title: `Tambah ${name}`, input: 'number', inputValue: 1,
                inputAttributes: { min: 1 }, showCancelButton: true, confirmButtonColor: '#F97316', confirmButtonText: 'Masuk Keranjang'
            });

            if (qty) {
                Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });
                try {
                    const res = await fetch(`${API_URL}/cart`, {
                        method: 'POST', headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                        body: JSON.stringify({ product_id: id, quantity: parseInt(qty) })
                    });
                    if (res.ok) {
                        Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Masuk keranjang', timer: 1000, showConfirmButton: false });
                    } else { Swal.fire('Gagal', 'Stok habis / Error', 'error'); }
                } catch (e) { Swal.fire('Error', 'Gagal koneksi', 'error'); }
            }
        }

        // 2. Buka Cart (OPEN MODAL)
        async function openCart() {
            const modal = document.getElementById('cartModal');
            const panel = document.getElementById('cartPanel');
            const container = document.getElementById('cartItems');
            const totalEl = document.getElementById('cartTotal');

            modal.classList.remove('hidden');
            setTimeout(() => { panel.classList.remove('translate-x-full'); }, 10);

            try {
                const res = await fetch(`${API_URL}/cart`, { headers: { 'Authorization': `Bearer ${token}` } });
                const json = await res.json();

                container.innerHTML = '';
                let grandTotal = 0;

                if (!json.data || json.data.length === 0) {
                    container.innerHTML = '<div class="text-center py-10"><p class="text-gray-400">Keranjang kosong.</p></div>';
                    totalEl.innerText = 'Rp 0';
                    return;
                }

                json.data.forEach(item => {
                    const subtotal = item.product.price * item.quantity;
                    grandTotal += subtotal;
                    const img = item.product.image_url || 'https://placehold.co/100';

                    container.innerHTML += `
                        <div class="flex gap-3 bg-white border border-gray-100 p-3 rounded-lg shadow-sm">
                            <img src="${img}" class="w-16 h-16 object-cover rounded bg-gray-100">
                            <div class="flex-grow">
                                <h4 class="font-bold text-sm text-[#002B5B] line-clamp-1">${item.product.name}</h4>
                                <p class="text-xs text-gray-500">Qty: ${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.product.price)}</p>
                                <p class="text-sm font-bold text-orange-500 mt-1">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</p>
                            </div>
                            <button onclick="deleteCartItem(${item.id})" class="text-red-400 hover:text-red-600 self-center p-2">🗑️</button>
                        </div>
                    `;
                });
                totalEl.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
            } catch (e) { container.innerHTML = '<p class="text-red-500 text-center">Gagal memuat cart.</p>'; }
        }

        // 3. Tutup Cart
        function closeCart() {
            const modal = document.getElementById('cartModal');
            const panel = document.getElementById('cartPanel');
            panel.classList.add('translate-x-full');
            setTimeout(() => { modal.classList.add('hidden'); }, 300);
        }

        // 4. Hapus Item
        async function deleteCartItem(id) {
            Swal.fire({
                title: 'Hapus item?', icon: 'warning', showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Ya'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    try {
                        await fetch(`${API_URL}/cart/${id}`, { method: 'DELETE', headers: { 'Authorization': `Bearer ${token}` } });
                        openCart(); // Reload Cart
                    } catch (e) { Swal.fire('Error', 'Gagal menghapus', 'error'); }
                }
            });
        }

        // 5. Checkout
        // --- CHECKOUT LOGIC ---

        // 1. Buka Modal Checkout (Tutup Cart dulu)
        function goToCheckout() {
            // Cek dulu apakah cart kosong (secara visual dari total harga)
            const totalText = document.getElementById('cartTotal').innerText;
            if (totalText === 'Rp 0') {
                Swal.fire('Ups', 'Keranjang masih kosong!', 'warning');
                return;
            }

            closeCart(); // Tutup modal keranjang
            document.getElementById('checkoutModal').classList.remove('hidden'); // Buka modal checkout
        }

        // 2. Tutup Modal Checkout
        function closeCheckout() {
            document.getElementById('checkoutModal').classList.add('hidden');
        }

        // 3. PROSES BAYAR (KIRIM KE API)
        async function processCheckout(e) {
            e.preventDefault(); // Mencegah reload halaman

            // Ambil data dari form
            const address = document.getElementById('address').value;
            const courier = document.getElementById('courier').value;
            const payment = document.getElementById('payment').value;

            Swal.fire({ title: 'Memproses Pembayaran...', didOpen: () => Swal.showLoading() });

            try {
                const res = await fetch(`${API_URL}/transactions`, {
                    method: 'POST',
                    headers: {
                        'Authorization': `Bearer ${token}`,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        address: address,
                        courier: courier,
                        payment_method: payment
                    })
                });

                const json = await res.json();

                if (res.ok) {
                    closeCheckout();
                    Swal.fire({
                        icon: 'success',
                        title: 'Pembayaran Berhasil!',
                        text: `Invoice: ${json.invoice}`,
                        confirmButtonText: 'Lihat Riwayat'
                    }).then(() => {
                        // Refresh Data
                        getProducts(); // Stok berkurang
                        getHistory();  // Muncul di riwayat
                    });
                } else {
                    Swal.fire('Gagal', json.message || 'Terjadi kesalahan', 'error');
                }

            } catch (error) {
                Swal.fire('Error', 'Gagal koneksi server', 'error');
            }
        }

    </script>
</body>
</html>
