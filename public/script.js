/* FILE: public/script.js
   FUNGSI: Frontend Logic (Auth, Produk, Keranjang, History, Admin)
*/

const API_URL = 'http://127.0.0.1:8000/api';
const token = localStorage.getItem('jwt_token');

// ELEMENT HTML UTAMA
const menuBtn = document.getElementById('menuBtn');
const mobileMenu = document.getElementById('mobileMenu');
const produkContainer = document.getElementById('produkContainer');
const loadingText = document.getElementById('loadingText');
const authButtons = document.getElementById('authButtons');
const riwayatContainer = document.getElementById('riwayatContainer');
// Element Modal Keranjang (Pastikan HTML Modal sudah dipasang di file .blade.php/.html)
const cartModal = document.getElementById('cartModal');
const cartPanel = document.getElementById('cartPanel');
const cartItemsContainer = document.getElementById('cartItems');
const cartTotalElement = document.getElementById('cartTotal');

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

                        <button onclick="addToCartConfirm(${item.id}, '${item.name}')" class="w-full bg-orange-500 text-white px-4 py-2 rounded-lg font-bold hover:bg-orange-600 transition shadow-md active:scale-95 flex items-center justify-center gap-2">
                            🛒 Masuk Keranjang
                        </button>
                    </div>
                </div>
            `;
            produkContainer.appendChild(card);
        });
    } catch (e) { console.error(e); }
}

// --- 3. FITUR KERANJANG (CART) ---

// A. Tambah ke Keranjang
window.addToCartConfirm = async function(id, name) {
    if (!token) {
        Swal.fire({ icon: 'warning', title: 'Login Dulu', text: 'Silakan login untuk belanja' }).then(() => window.location.href = '/login');
        return;
    }

    const { value: qty } = await Swal.fire({
        title: `Tambah ${name}`,
        input: 'number',
        inputValue: 1,
        inputAttributes: { min: 1 },
        showCancelButton: true,
        confirmButtonColor: '#F97316',
        confirmButtonText: 'Masuk Keranjang'
    });

    if (qty) {
        Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });
        try {
            const res = await fetch(`${API_URL}/cart`, {
                method: 'POST',
                headers: { 'Authorization': `Bearer ${token}`, 'Content-Type': 'application/json' },
                body: JSON.stringify({ product_id: id, quantity: parseInt(qty) })
            });
            const json = await res.json();
            if (res.ok) {
                Swal.fire({ icon: 'success', title: 'Berhasil', text: 'Produk masuk keranjang', timer: 1500, showConfirmButton: false });
            } else {
                Swal.fire('Gagal', json.message, 'error');
            }
        } catch (e) { Swal.fire('Error', 'Gagal koneksi server', 'error'); }
    }
};

// B. Buka Modal Keranjang
window.openCart = async function() {
    const modal = document.getElementById('cartModal');
    const panel = document.getElementById('cartPanel');
    const container = document.getElementById('cartItems');
    const totalEl = document.getElementById('cartTotal');

    if(!modal) return; // Cegah error jika modal html belum ada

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
    } catch (e) {
        console.error(e);
        container.innerHTML = '<p class="text-red-500 text-center">Gagal memuat cart.</p>';
    }
};

// C. Tutup Keranjang
window.closeCart = function() {
    const modal = document.getElementById('cartModal');
    const panel = document.getElementById('cartPanel');
    if(!modal) return;
    panel.classList.add('translate-x-full');
    setTimeout(() => { modal.classList.add('hidden'); }, 300);
};

// D. Hapus Item Keranjang
window.deleteCartItem = async function(id) {
    Swal.fire({
        title: 'Hapus item?', icon: 'warning', showCancelButton: true,
        confirmButtonColor: '#d33', confirmButtonText: 'Ya'
    }).then(async (result) => {
        if (result.isConfirmed) {
            try {
                await fetch(`${API_URL}/cart/${id}`, { method: 'DELETE', headers: { 'Authorization': `Bearer ${token}` } });
                openCart(); // Reload Cart
            } catch (e) { Swal.fire('Error', 'Gagal menghapus', 'error'); }
        }
    });
};

// E. Checkout (Placeholder Tahap Selanjutnya)
window.goToCheckout = function() {
    closeCart();
    Swal.fire('Info', 'Fitur Checkout & Pembayaran akan dibuat di Tahap 5!', 'info');
};

// --- 4. ADMIN UPDATE (Method Spoofing) ---
window.handleUpdateProduct = async function(productId) {
    let formData = new FormData();
    formData.append('name', document.getElementById('name').value);
    formData.append('price', document.getElementById('price').value);
    formData.append('stock', document.getElementById('stock').value);
    formData.append('category', document.getElementById('category').value);
    formData.append('description', document.getElementById('description').value);

    let imgInput = document.getElementById('image');
    if (imgInput.files[0]) formData.append('image', imgInput.files[0]);

    formData.append('_method', 'PUT');

    Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });

    try {
        const res = await fetch(`${API_URL}/products/${productId}`, {
            method: 'POST',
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


// --- 5. HISTORY TRANSAKSI ---
async function loadHistory() {
    // Pastikan elemen ada (misal di halaman dashboard)
    const container = document.getElementById('transaction-list') || document.getElementById('riwayatContainer');
    if (!container) return;

    try {
        const res = await fetch(`${API_URL}/history`, { headers: { 'Authorization': `Bearer ${token}` } });
        const json = await res.json();

        container.innerHTML = '';
        if (!json.data || json.data.length === 0) {
            container.innerHTML = '<p class="text-center text-gray-400 text-sm py-4">Belum ada transaksi.</p>';
            return;
        }

        json.data.forEach(t => {
            const total = new Intl.NumberFormat('id-ID').format(t.total_price);
            let itemsHtml = '';
            if (t.details && t.details.length > 0) {
                t.details.forEach(d => {
                    const nama = d.product ? d.product.name : 'Produk Dihapus';
                    itemsHtml += `
                        <div class="flex justify-between items-start mt-1">
                            <h4 class="font-bold text-sm text-gray-800 line-clamp-1 w-2/3">${nama}</h4>
                            <span class="text-xs text-gray-500">x${d.quantity}</span>
                        </div>
                    `;
                });
            }

            container.innerHTML += `
                <div class="mb-3 pb-3 border-b border-gray-100 last:border-0 hover:bg-gray-50 p-2 rounded transition">
                    <div class="flex justify-between items-center mb-1">
                        <span class="text-[10px] bg-gray-200 text-gray-600 px-2 py-0.5 rounded font-mono">${t.invoice_code}</span>
                        <span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded-full font-bold">${t.status}</span>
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
    }


}

// --- 6. AUTO RUN ---
document.addEventListener('DOMContentLoaded', () => {
    checkAuth();
    loadProducts();
    loadHistory();
});
