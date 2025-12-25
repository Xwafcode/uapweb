<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang & Checkout - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans min-h-screen">

    <nav class="bg-[#002B5B] text-white p-4 sticky top-0 z-50 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="font-bold text-xl">Keranjang Belanja</h1>
            <a href="/dashboard" class="text-sm hover:underline font-semibold bg-white/10 px-3 py-1 rounded">Lanjut Belanja</a>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8 flex flex-col md:flex-row gap-6">

        <div class="w-full md:w-2/3">
            <div id="cart-container" class="bg-white rounded-xl shadow-sm p-6 min-h-[300px]">
                <p class="text-center text-gray-400 mt-10">Memuat keranjang...</p>
            </div>
        </div>

        <div class="w-full md:w-1/3">
            <div class="bg-white rounded-xl shadow-sm p-6 sticky top-24">
                <h3 class="font-bold text-lg text-[#002B5B] mb-4 border-b pb-2">Ringkasan Pesanan</h3>

                <div class="flex justify-between mb-6">
                    <span class="text-gray-600">Total Harga</span>
                    <span id="total-display" class="font-bold text-2xl text-[#00AEEF]">Rp 0</span>
                </div>

                <form id="checkoutForm" onsubmit="handleCheckout(event)">
                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Alamat Pengiriman</label>
                        <textarea id="address" rows="3" class="w-full border rounded p-2 text-sm focus:ring-2 focus:ring-blue-500 outline-none" placeholder="Jl. Mawar No. 12, Jakarta..." required></textarea>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Kurir</label>
                        <select id="courier" class="w-full border rounded p-2 text-sm bg-white" required>
                            <option value="JNE">JNE (Reguler)</option>
                            <option value="J&T">J&T Express</option>
                            <option value="SiCepat">SiCepat</option>
                            <option value="GoSend">GoSend (Instant)</option>
                        </select>
                    </div>

                    <div class="mb-6">
                        <label class="block text-sm font-bold text-gray-700 mb-1">Metode Pembayaran</label>
                        <select id="payment" class="w-full border rounded p-2 text-sm bg-white" required>
                            <option value="BCA">Transfer Bank BCA</option>
                            <option value="MANDIRI">Transfer Bank Mandiri</option>
                            <option value="COD">COD (Bayar di Tempat)</option>
                            <option value="QRIS">QRIS / E-Wallet</option>
                        </select>
                    </div>

                    <button type="submit" id="btn-checkout" class="w-full bg-[#002B5B] text-white py-3 rounded-lg font-bold hover:bg-[#001F41] transition shadow-lg disabled:bg-gray-400">
                        Bayar Sekarang
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        const token = localStorage.getItem('jwt_token');

        // 1. LOAD KERANJANG
        async function loadCart() {
            if(!token) return window.location.href = '/login';

            const res = await fetch(`${API_URL}/cart`, {
                headers: { 'Authorization': `Bearer ${token}` }
            });
            const json = await res.json();

            const container = document.getElementById('cart-container');
            container.innerHTML = '';
            let total = 0;

            if(json.data.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-10">
                        <p class="text-gray-500 mb-4">Keranjang Anda kosong.</p>
                        <a href="/dashboard" class="bg-[#00AEEF] text-white px-4 py-2 rounded font-bold">Belanja Sekarang</a>
                    </div>`;
                document.getElementById('btn-checkout').disabled = true;
                document.getElementById('total-display').innerText = 'Rp 0';
                return;
            }

            document.getElementById('btn-checkout').disabled = false;

            json.data.forEach(item => {
                const subtotal = item.product.price * item.quantity;
                total += subtotal;

                container.innerHTML += `
                    <div class="flex gap-4 border-b border-gray-100 py-4 last:border-0">
                        <img src="${item.product.image_url || 'https://placehold.co/100'}" class="w-20 h-20 object-cover rounded-lg bg-gray-100">
                        <div class="flex-grow">
                            <h4 class="font-bold text-[#002B5B] line-clamp-1">${item.product.name}</h4>
                            <p class="text-sm text-gray-500 mb-2">${item.quantity} x Rp ${new Intl.NumberFormat('id-ID').format(item.product.price)}</p>
                            <button onclick="deleteItem(${item.id})" class="text-red-500 text-xs font-bold hover:underline">Hapus</button>
                        </div>
                        <div class="text-right self-center">
                            <p class="font-bold text-gray-800">Rp ${new Intl.NumberFormat('id-ID').format(subtotal)}</p>
                        </div>
                    </div>
                `;
            });

            document.getElementById('total-display').innerText = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }

        // 2. HAPUS ITEM
        async function deleteItem(id) {
            Swal.fire({
                title: 'Hapus barang?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal'
            }).then(async (res) => {
                if(res.isConfirmed) {
                    await fetch(`${API_URL}/cart/${id}`, {
                        method: 'DELETE',
                        headers: { 'Authorization': `Bearer ${token}` }
                    });
                    loadCart();
                }
            });
        }

        // 3. PROSES CHECKOUT (BAYAR)
        async function handleCheckout(e) {
            e.preventDefault();

            const address = document.getElementById('address').value;
            const courier = document.getElementById('courier').value;
            const payment = document.getElementById('payment').value;

            Swal.fire({
                title: 'Konfirmasi Pembayaran',
                text: `Total ${document.getElementById('total-display').innerText}. Lanjutkan?`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Bayar',
                confirmButtonColor: '#002B5B'
            }).then(async (result) => {
                if (result.isConfirmed) {
                    Swal.fire({ title: 'Memproses Transaksi...', allowOutsideClick: false, didOpen: () => Swal.showLoading() });

                    try {
                        const res = await fetch(`${API_URL}/checkout`, {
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
                            Swal.fire({
                                icon: 'success',
                                title: 'Pembayaran Berhasil!',
                                text: `Invoice: ${json.invoice}. Barang segera dikirim.`,
                            }).then(() => {
                                window.location.href = '/dashboard'; // Atau arahkan ke halaman history
                            });
                        } else {
                            Swal.fire('Gagal', json.message, 'error');
                        }
                    } catch (err) {
                        Swal.fire('Error', 'Gagal menghubungi server', 'error');
                    }
                }
            });
        }

        loadCart();
    </script>
</body>
</html>
