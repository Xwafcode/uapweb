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

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        const token = localStorage.getItem('jwt_token');

        // 1. CEK TOKEN
        if (!token) {
            window.location.href = '/login';
        }

        // 2. JALANKAN SAAT LOAD
        document.addEventListener('DOMContentLoaded', () => {
            getProfile();
            getProducts();
            getTransactions(); // <-- Ini fungsi yang kita perbaiki
        });

        // --- A. AMBIL PROFIL ---
        async function getProfile() {
            try {
                const res = await fetch(`${API_URL}/auth/me`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                if (!res.ok) throw new Error('Token expired');
                const data = await res.json();
                document.getElementById('userName').innerText = `Halo, ${data.name}`;
            } catch (error) {
                logout();
            }
        }

        // --- B. AMBIL PRODUK ---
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
                            <button onclick="buyConfirm(${p.id}, '${p.name}')" class="mt-auto w-full bg-[#002B5B] text-white py-2 rounded-lg font-semibold hover:bg-[#001F42] transition">
                                Beli Sekarang
                            </button>
                        </div>
                    `;
                });
            } catch (e) { console.error("Gagal load produk"); }
        }

        // --- C. AMBIL HISTORY TRANSAKSI (INI YANG DIPERBAIKI) ---
        async function getTransactions() {
            try {
                // PERBAIKAN 1: Gunakan endpoint '/history', BUKAN '/transactions'
                const res = await fetch(`${API_URL}/history`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });

                const json = await res.json();
                const container = document.getElementById('transaction-list');
                container.innerHTML = '';

                // Cek jika data kosong
                if (!json.data || json.data.length === 0) {
                    container.innerHTML = '<p class="text-center text-gray-400 text-sm py-4">Belum ada transaksi.</p>';
                    return;
                }

                json.data.forEach(t => {
                    const total = new Intl.NumberFormat('id-ID').format(t.total_price);
                    const date = new Date(t.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'short' });

                    // PERBAIKAN 2: Looping detail barang (karena struktur data berubah)
                    let itemsHtml = '';
                    if (t.details && t.details.length > 0) {
                        t.details.forEach(d => {
                            const namaProduk = d.product ? d.product.name : 'Produk Dihapus';
                            itemsHtml += `
                                <div class="flex justify-between items-start mt-1">
                                    <h4 class="font-bold text-sm text-gray-800 line-clamp-1 w-2/3">${namaProduk}</h4>
                                    <span class="text-xs text-gray-500">x${d.quantity}</span>
                                </div>
                            `;
                        });
                    }

                    container.innerHTML += `
                        <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 hover:bg-gray-50 p-2 rounded transition">
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-[10px] bg-gray-200 text-gray-600 px-2 py-0.5 rounded font-mono">${t.invoice_code}</span>
                                <span class="text-[10px] text-gray-400">${date}</span>
                            </div>

                            ${itemsHtml}

                            <div class="flex justify-end items-center mt-2 border-t border-dashed border-gray-200 pt-1">
                                <p class="text-sm font-bold text-[#00AEEF]">Rp ${total}</p>
                            </div>
                        </div>
                    `;
                });

            } catch (error) {
                console.error("Error history:", error);
                document.getElementById('transaction-list').innerHTML = '<p class="text-center text-red-400 text-sm">Gagal memuat data.</p>';
            }
        }

        // --- D. KONFIRMASI BELI ---
        async function buyConfirm(id, name) {
            const { value: qty } = await Swal.fire({
                title: `Beli ${name}`,
                input: 'number',
                inputValue: 1,
                inputAttributes: { min: 1 },
                showCancelButton: true,
                confirmButtonColor: '#002B5B',
                confirmButtonText: 'Bayar'
            });

            if (qty) {
                Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading() });
                try {
                    // Endpoint Checkout tetap '/transactions' (POST)
                    const res = await fetch(`${API_URL}/transactions`, {
                        method: 'POST',
                        headers: {
                            'Authorization': `Bearer ${token}`,
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ product_id: id, quantity: parseInt(qty) })
                    });
                    const json = await res.json();
                    if (res.ok) {
                        Swal.fire('Berhasil!', 'Transaksi sukses.', 'success');
                        getProducts();     // Refresh Stok
                        getTransactions(); // Refresh History (Langsung Muncul!)
                    } else {
                        Swal.fire('Gagal!', json.message || 'Error', 'error');
                    }
                } catch (e) {
                    Swal.fire('Error', 'Gagal koneksi', 'error');
                }
            }
        }

        // --- E. LOGOUT ---
        function logout() {
            localStorage.removeItem('jwt_token');
            window.location.href = '/login';
        }
    </script>
</body>
</html>
