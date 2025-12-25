<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Member - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        .animate-fade-in-up { animation: fadeInUp 0.3s ease-out; }
        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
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
                <button onclick="closeCart()" class="text-white hover:text-gray-300 text-2xl">✕</button>
            </div>

            <div id="cartItems" class="flex-grow overflow-y-auto p-5 space-y-4">
                <p class="text-center text-gray-500 mt-10">Memuat keranjang...</p>
            </div>

            <div class="p-5 border-t bg-gray-50">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600 font-semibold">Total Harga:</span>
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
            <button onclick="closeCheckout()" class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 text-xl">✕</button>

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

        // 1. PROTEKSI AUTH
        if (!token) window.location.href = '/login';

        // 2. BOOTSTRAP DATA
        document.addEventListener('DOMContentLoaded', () => {
            getProfile();
            getProducts();
            getHistory();
        });

        // --- FUNGSI AUTH ---
        async function getProfile() {
            try {
                const res = await fetch(`${API_URL}/auth/me`, { headers: { 'Authorization': `Bearer ${token}` } });
                if (!res.ok) throw new Error('Expired');
                const data = await res.json();
                document.getElementById('userName').innerText = `Halo, ${data.name}`;
            } catch (error) { logout(); }
        }

        function logout() {
            localStorage.removeItem('jwt_token');
            window.location.href = '/login';
        }

        // --- FUNGSI PRODUK (MENGGUNAKAN SLUG) ---
        async function getProducts() {
            try {
                const res = await fetch(`${API_URL}/products`);
                const json = await res.json();
                const container = document.getElementById('product-list');
                container.innerHTML = '';

                if (!json.data || !json.data.data) return;

                json.data.data.forEach(p => {
                    const priceFormatted = new Intl.NumberFormat('id-ID').format(p.price);
                    container.innerHTML += `
                        <div onclick="window.location.href='/dashboard/${p.slug}'" class="border rounded-lg p-4 hover:shadow-lg transition bg-white flex flex-col cursor-pointer group">
                            <img src="${p.image_url || 'https://placehold.co/400x300'}" class="w-full h-40 object-cover rounded-md mb-3 bg-gray-100 group-hover:scale-105 transition">
                            <h3 class="font-bold text-lg text-gray-800 leading-tight mb-1 line-clamp-1">${p.name}</h3>
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded font-bold">${p.category}</span>
                                <span class="text-xs text-gray-500">Stok: ${p.stock}</span>
                            </div>
                            <p class="text-[#00AEEF] font-bold text-xl">Rp ${priceFormatted}</p>
                            <p class="text-xs text-gray-400 mt-2 italic">Klik untuk detail produk</p>
                        </div>
                    `;
                });
            } catch (e) { console.error("Gagal load produk", e); }
        }

        // --- FUNGSI KERANJANG BELANJA ---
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
                    container.innerHTML = '<p class="text-center text-gray-400 py-10">Keranjang kosong.</p>';
                    totalEl.innerText = 'Rp 0';
                    return;
                }

                json.data.forEach(item => {
                    const subtotal = item.product.price * item.quantity;
                    grandTotal += subtotal;
                    container.innerHTML += `
                        <div class="flex gap-3 bg-white border border-gray-100 p-3 rounded-lg shadow-sm">
                            <img src="${item.product.image_url || 'https://placehold.co/100'}" class="w-16 h-16 object-cover rounded bg-gray-100">
                            <div class="flex-grow">
                                <h4 class="font-bold text-sm text-[#002B5B] line-clamp-1">${item.product.name}</h4>
                                <p class="text-xs text-gray-500">${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.product.price)}</p>
                                <p class="text-sm font-bold text-orange-500">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</p>
                            </div>
                            <button onclick="deleteCartItem(${item.id})" class="text-red-400 hover:text-red-600 p-2 text-xl">🗑️</button>
                        </div>
                    `;
                });
                totalEl.innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(grandTotal);
            } catch (e) { container.innerHTML = '<p class="text-red-500 text-center">Gagal memuat cart.</p>'; }
        }

        function closeCart() {
            document.getElementById('cartPanel').classList.add('translate-x-full');
            setTimeout(() => { document.getElementById('cartModal').classList.add('hidden'); }, 300);
        }

        async function deleteCartItem(id) {
            try {
                await fetch(`${API_URL}/cart/${id}`, { method: 'DELETE', headers: { 'Authorization': `Bearer ${token}` } });
                openCart();
            } catch (e) { Swal.fire('Error', 'Gagal hapus', 'error'); }
        }

        // --- FUNGSI CHECKOUT ---
        function goToCheckout() {
            const totalText = document.getElementById('cartTotal').innerText;
            if (totalText === 'Rp 0') return Swal.fire('Ups', 'Keranjang kosong!', 'warning');
            closeCart();
            document.getElementById('checkoutModal').classList.remove('hidden');
        }

        function closeCheckout() {
            document.getElementById('checkoutModal').classList.add('hidden');
        }

        async function processCheckout(e) {
            e.preventDefault();
            const address = document.getElementById('address').value;
            const courier = document.getElementById('courier').value;
            const payment = document.getElementById('payment').value;

            Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading() });

            try {
                const res = await fetch(`${API_URL}/transactions`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                    body: JSON.stringify({ address, courier, payment_method: payment })
                });
                const json = await res.json();
                if (res.ok) {
                    closeCheckout();
                    Swal.fire('Berhasil!', 'Pembelian sukses.', 'success').then(() => {
                        getProducts(); getHistory();
                    });
                } else {
                    Swal.fire('Gagal', json.message, 'error');
                }
            } catch (e) { Swal.fire('Error', 'Server Error', 'error'); }
        }

        // --- FUNGSI RIWAYAT (HISTORY) ---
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
                    let items = t.details.map(d => `<div class="flex justify-between text-xs mt-1"><span class="w-2/3 truncate">${d.product ? d.product.name : 'Produk Dihapus'}</span><span>x${d.quantity}</span></div>`).join('');
                    container.innerHTML += `
                        <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 hover:bg-gray-50 p-2 rounded transition">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-[10px] bg-gray-200 px-2 rounded font-mono">${t.invoice_code}</span>
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">${t.status}</span>
                            </div>
                            ${items}
                            <div class="text-right mt-2 text-sm font-bold text-[#00AEEF]">Rp ${new Intl.NumberFormat('id-ID').format(t.total_price)}</div>
                        </div>`;
                });
            } catch (e) { console.error("History Error", e); }
        }
    </script>
</body>
</html>
