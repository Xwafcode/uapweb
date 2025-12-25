/* FILE: public/script.js
   FUNGSI: Frontend Logic (Auth, Produk, Transaksi, History)
*/

const API_URL = 'http://127.0.0.1:8000/api';
const token = localStorage.getItem('jwt_token');

// ELEMENT HTML
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
const produkContainer = document.getElementById('produkContainer');
const loadingText = document.getElementById('loadingText');
const authButtons = document.getElementById('authButtons');
const riwayatContainer = document.getElementById('riwayatContainer'); // Element History

// --- 1. NAVIGASI & AUTH ---
function checkAuth() {
    if (!authButtons) return;
    if (token) {
        authButtons.innerHTML = `
            <a href="/dashboard" class="bg-green-600 text-white font-semibold px-4 py-2 rounded-lg hover:bg-green-700 transition shadow">Dashboard</a>
            <button onclick="logout()" class="bg-red-500 text-white font-semibold px-4 py-2 rounded-lg hover:bg-red-600 transition shadow">Logout</button>
        `;
    } else {
        authButtons.innerHTML = `
             <a href="/login" class="text-white hover:text-[#00AEEF] px-4 py-2 font-medium">Masuk</a>
             <a href="/register" class="bg-[#00AEEF] text-white font-semibold px-4 py-2 rounded-lg hover:bg-[#0095CC] transition shadow">Daftar</a>
        `;
    }
}

function logout() {
    localStorage.removeItem('jwt_token');
    Swal.fire({ icon: 'success', title: 'Logout Berhasil', showConfirmButton: false, timer: 1500 }).then(() => {
        window.location.href = '/';
    });
}

if (menuBtn) {
    menuBtn.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
        mobileMenu.classList.toggle('flex');
    });
}

// --- 2. LOAD PRODUK ---
async function loadProducts() {
    if (!produkContainer) return;
    try {
        const response = await fetch(`${API_URL}/products`);
        const json = await response.json();
        if (loadingText) loadingText.remove();
        produkContainer.innerHTML = '';

        const products = json.data.data ? json.data.data : [];
        if (products.length === 0) {
            produkContainer.innerHTML = '<p class="text-center col-span-full text-gray-500">Produk Kosong.</p>';
            return;
        }

        products.forEach(item => {
            const harga = new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(item.price);
            const img = item.image_url || 'https://placehold.co/400x300?text=No+Image';

            const card = document.createElement('div');
            card.className = 'bg-white rounded-xl shadow-md hover:shadow-xl overflow-hidden transition transform hover:scale-105 flex flex-col h-full';
            card.innerHTML = `
                <div class="h-56 overflow-hidden bg-gray-100 relative group">
                    <img src="${img}" class="w-full h-full object-cover group-hover:scale-110 transition duration-500">
                    <div class="absolute top-2 right-2 bg-white/90 px-2 py-1 rounded text-xs font-bold text-[#002B5B]">Stok: ${item.stock}</div>
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <h4 class="font-bold text-[#002B5B] text-lg mb-1">${item.name}</h4>
                    <span class="text-xs text-[#00AEEF] bg-blue-50 px-2 py-1 rounded w-fit mb-3 font-bold border border-blue-100">${item.category}</span>
                    <p class="text-gray-500 text-sm mb-4 line-clamp-2 flex-grow">${item.description || '-'}</p>
                    <div class="mt-auto pt-4 border-t border-gray-100">
                        <div class="flex justify-between items-end mb-3">
                            <span class="font-bold text-xl text-gray-800">${harga}</span>
                        </div>
                        <button onclick="buyProduct(${item.id})" class="w-full bg-[#00AEEF] text-white px-4 py-2 rounded-lg font-bold hover:bg-[#0095CC] transition shadow-md active:scale-95">
                            + Keranjang
                        </button>
                    </div>
                </div>
            `;
            produkContainer.appendChild(card);
        });
    } catch (e) { console.error(e); }
}

// --- 3. TRANSAKSI (BELI) ---
window.buyProduct = async function(productId) {
    if (!token) {
        Swal.fire({ icon: 'warning', title: 'Login Dulu', text: 'Silakan login untuk belanja' }).then(() => window.location.href = '/login');
        return;
    }
    const { value: qty } = await Swal.fire({
        title: 'Jumlah Beli', input: 'number', inputValue: 1, inputAttributes: { min: 1 }, showCancelButton: true
    });

    if (qty) {
        Swal.fire({ title: 'Memproses...', didOpen: () => Swal.showLoading() });
        try {
            const res = await fetch(`${API_URL}/transactions`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: productId, quantity: parseInt(qty) })
            });
            const json = await res.json();
            if (res.ok) {
                Swal.fire('Sukses', 'Pembelian Berhasil!', 'success');
                loadProducts(); // Refresh stok
                loadHistory();  // Refresh history (BARU)
            } else {
                Swal.fire('Gagal', json.message, 'error');
            }
        } catch (e) { Swal.fire('Error', 'Koneksi Gagal', 'error'); }
    }
};

// --- 4. ADMIN UPDATE (POST via METHOD SPOOFING) ---
window.handleUpdateProduct = async function(productId) {
    let formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('price', document.getElementById('price').value);
    formData.append('stock', document.getElementById('stock').value);
    formData.append('category', document.getElementById('category').value);
    formData.append('description', document.getElementById('description').value);

    let imgInput = document.getElementById('image');
    if (imgInput.files[0]) formData.append('image', imgInput.files[0]);

    // TRICK AGAR DIBACA PUT OLEH LARAVEL
    formData.append('_method', 'PUT');

    Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });

    try {
        const res = await fetch(`${API_URL}/products/${productId}`, {
            method: 'POST', // Fisik POST
            headers: { 'Authorization': `Bearer ${token}` },
            body: formData
        });
        const json = await res.json();
        if (res.ok) {
            Swal.fire('Sukses', 'Produk Updated', 'success').then(() => window.location.reload());
        } else {
            Swal.fire('Gagal', json.message, 'error');
        }
    } catch (e) { Swal.fire('Error', 'Gagal update', 'error'); }
};


        async function getTransactions() {
            try {
                const res = await fetch(`${API_URL}/transactions`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });

                // Cek jika token expired / error
                if (!res.ok) throw new Error('Gagal memuat history');

                const json = await res.json();
                const container = document.getElementById('transaction-list');
                container.innerHTML = '';

                if (!json.data || json.data.length === 0) {
                    container.innerHTML = '<p class="text-center text-gray-400 text-sm py-4">Belum ada transaksi.</p>';
                    return;
                }

                json.data.forEach(t => {
                    const total = new Intl.NumberFormat('id-ID').format(t.total_price);

                    // KITA LOOPING DETAIL BARANGNYA
                    // (Karena 1 transaksi bisa jadi nanti isinya banyak barang)
                    let barangHtml = '';

                    if (t.details && t.details.length > 0) {
                        t.details.forEach(d => {
                            // Cek jika produknya masih ada atau sudah dihapus
                            const namaProduk = d.product ? d.product.name : 'Produk telah dihapus';
                            const qty = d.quantity;

                            barangHtml += `
                                <div class="flex justify-between items-start mb-1">
                                    <h4 class="font-bold text-sm text-gray-800 line-clamp-1 w-2/3">${namaProduk}</h4>
                                    <span class="text-xs text-gray-500">x${qty}</span>
                                </div>
                            `;
                        });
                    }

                    // Render Kartu History
                    container.innerHTML += `
                        <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 hover:bg-gray-50 p-2 rounded transition">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-[10px] bg-gray-200 text-gray-600 px-2 py-0.5 rounded font-mono">
                                    ${t.invoice_code}
                                </span>
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">
                                    ${t.status}
                                </span>
                            </div>

                            <div class="mb-2">
                                ${barangHtml}
                            </div>

                            <div class="flex justify-end items-center border-t border-dashed border-gray-200 pt-2">
                                <span class="text-xs text-gray-400 mr-2">Total:</span>
                                <p class="text-sm font-bold text-[#00AEEF]">Rp ${total}</p>
                            </div>
                        </div>
                    `;
                });

            } catch (error) {
                console.error("Error history:", error);
                document.getElementById('transaction-list').innerHTML =
                    '<p class="text-center text-red-400 text-sm py-4">Gagal memuat data.</p>';
            }
        }

// --- 6. JALANKAN SAAT LOAD ---
document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
    loadProducts();
    loadHistory(); // <-- Panggil Fungsi History Disini
});
