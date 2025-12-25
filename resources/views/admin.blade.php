<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - GoGrosir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</head>
<body class="bg-gray-100 font-sans">

    <nav class="bg-gray-900 text-white shadow-md fixed w-full top-0 z-50">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <h1 class="text-xl font-bold tracking-wide text-yellow-400">GoGrosir ADMIN</h1>
            <div class="flex items-center gap-4">
                <span id="adminName" class="text-sm font-semibold">Loading...</span>
                <button onclick="logout()" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm transition">
                    Logout
                </button>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-6 pt-24 pb-10">

        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Manajemen Produk</h2>
            <button onclick="openModal('create')" class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow font-semibold flex items-center gap-2">
                <span>+</span> Tambah Produk
            </button>
        </div>

        <div class="bg-white rounded-xl shadow overflow-hidden border border-gray-200">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Gambar</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Info Produk</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Harga</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Stok</th>
                        <th class="px-6 py-3 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody id="admin-product-list" class="bg-white divide-y divide-gray-200">
                    <tr><td colspan="5" class="text-center py-4">Memuat data...</td></tr>
                </tbody>
            </table>
        </div>
    </div>

    <div id="productModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[60]">
        <div class="bg-white p-8 rounded-lg w-full max-w-lg shadow-xl relative animate-fade-in max-h-[90vh] overflow-y-auto">
            <h3 id="modalTitle" class="text-xl font-bold mb-4 text-[#002B5B]">Tambah Produk</h3>

            <form id="productForm">
                <input type="hidden" id="productId"> <div class="mb-3">
                    <label class="block text-sm font-bold mb-1">Nama Produk</label>
                    <input type="text" id="name" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" required>
                </div>

                <div class="grid grid-cols-2 gap-4 mb-3">
                    <div>
                        <label class="block text-sm font-bold mb-1">Harga (Rp)</label>
                        <input type="number" id="price" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                    <div>
                        <label class="block text-sm font-bold mb-1">Stok</label>
                        <input type="number" id="stock" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-bold mb-1">Kategori</label>
                    <select id="category" class="w-full border p-2 rounded focus:ring-2 focus:ring-blue-500 outline-none">
                        <option value="Sembako">Sembako</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Horeka">Horeka</option>
                        <option value="Ibu & Anak">Ibu & Anak</option>
                        <option value="Alat Tulis">Alat Tulis</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="block text-sm font-bold mb-1">Deskripsi</label>
                    <textarea id="description" class="w-full border p-2 rounded h-20 focus:ring-2 focus:ring-blue-500 outline-none"></textarea>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-bold mb-1">Gambar Produk</label>
                    <input type="file" id="image" class="w-full border p-2 rounded bg-gray-50">
                    <p class="text-xs text-gray-500 mt-1" id="imageHelp">*Biarkan kosong jika tidak ingin mengubah gambar saat edit</p>
                </div>

                <div class="flex justify-end gap-3 pt-4 border-t">
                    <button type="button" onclick="closeModal()" class="px-4 py-2 bg-gray-300 rounded hover:bg-gray-400 font-medium">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 font-medium">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const API_URL = 'http://127.0.0.1:8000/api';
        const token = localStorage.getItem('jwt_token');

        // 1. Cek Admin & Load Data
        async function initAdmin() {
            if (!token) return window.location.href = '/login';

            try {
                // Cek Role via API
                const res = await fetch(`${API_URL}/auth/me`, {
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                const user = await res.json();

                // Jika bukan admin, tendang ke dashboard user
                if (user.role !== 'admin') {
                    window.location.href = '/dashboard';
                    return;
                }

                document.getElementById('adminName').innerText = user.name;
                loadProducts(); // Load data tabel
            } catch (e) {
                localStorage.removeItem('jwt_token');
                window.location.href = '/login';
            }
        }

        // 2. Load Produk ke Tabel
        async function loadProducts() {
            const res = await fetch(`${API_URL}/products`);
            const json = await res.json();
            const tbody = document.getElementById('admin-product-list');
            tbody.innerHTML = '';

            json.data.data.forEach(p => {
                const img = p.image_url ? p.image_url : 'https://placehold.co/100?text=No+Img';

                tbody.innerHTML += `
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><img src="${img}" class="h-12 w-12 object-cover rounded shadow-sm"></td>
                        <td class="px-6 py-4">
                            <div class="font-bold text-gray-800">${p.name}</div>
                            <div class="text-xs text-blue-600 bg-blue-50 px-2 py-0.5 rounded w-fit mt-1">${p.category}</div>
                        </td>
                        <td class="px-6 py-4">Rp ${parseInt(p.price).toLocaleString()}</td>
                        <td class="px-6 py-4">
                            <span class="${p.stock < 5 ? 'text-red-600 font-bold' : 'text-gray-800'}">${p.stock}</span>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-2">
                                <button onclick="editProduct(${p.id})" class="bg-yellow-500 text-white px-3 py-1.5 rounded text-xs hover:bg-yellow-600 shadow-sm transition">Edit</button>
                                <button onclick="deleteProduct(${p.id})" class="bg-red-500 text-white px-3 py-1.5 rounded text-xs hover:bg-red-600 shadow-sm transition">Hapus</button>
                            </div>
                        </td>
                    </tr>
                `;
            });
        }

        // 3. Handle Submit (Create / Update)
        document.getElementById('productForm').addEventListener('submit', async (e) => {
            e.preventDefault();

            const id = document.getElementById('productId').value;
            const isEdit = !!id; // True jika sedang edit

            // Gunakan FormData agar bisa upload file
            const formData = new FormData();
            formData.append('name', document.getElementById('name').value);
            formData.append('price', document.getElementById('price').value);
            formData.append('stock', document.getElementById('stock').value);
            formData.append('category', document.getElementById('category').value);
            formData.append('description', document.getElementById('description').value);

            const imageFile = document.getElementById('image').files[0];
            if (imageFile) {
                formData.append('image', imageFile);
            }

            let url = `${API_URL}/products`;
            // Jika POST biasa (Create) tidak perlu _method spoofing

            if (isEdit) {
                url = `${API_URL}/products/${id}`;
                // KITA HAPUS _method PUT KARENA ROUTE KITA SUDAH POST
                // formData.append('_method', 'PUT');  <-- Hapus atau beri komentar baris ini
            }

            Swal.fire({ title: 'Menyimpan...', didOpen: () => Swal.showLoading() });

            try {
                const res = await fetch(url, {
                    method: 'POST', // Selalu gunakan POST jika pakai FormData
                    headers: { 'Authorization': `Bearer ${token}` },
                    body: formData
                });

                if (res.ok) {
                    Swal.fire('Sukses', 'Data berhasil disimpan', 'success');
                    closeModal();
                    loadProducts();
                } else {
                    const err = await res.json();
                    Swal.fire('Gagal', err.message || 'Cek kembali inputan', 'error');
                }
            } catch (e) {
                Swal.fire('Error', 'Gagal koneksi server', 'error');
            }
        });

        // 4. Helper: Buka Modal Edit
        async function editProduct(id) {
            Swal.showLoading(); // Tampilkan loading sebentar
            const res = await fetch(`${API_URL}/products/${id}`);
            const json = await res.json();
            const p = json.data;
            Swal.close();

            // Isi Form
            document.getElementById('productId').value = p.id;
            document.getElementById('name').value = p.name;
            document.getElementById('price').value = Math.floor(p.price); // Hilangkan desimal
            document.getElementById('stock').value = p.stock;
            document.getElementById('category').value = p.category;
            document.getElementById('description').value = p.description;

            document.getElementById('modalTitle').innerText = 'Edit Produk';
            document.getElementById('imageHelp').innerText = '*Kosongkan jika gambar tidak ingin diubah';
            openModal();
        }

        // 5. Helper: Hapus Produk
        async function deleteProduct(id) {
            const confirm = await Swal.fire({
                title: 'Hapus Produk?',
                text: "Data yang dihapus tidak bisa dikembalikan!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Ya, Hapus!'
            });

            if (confirm.isConfirmed) {
                Swal.showLoading();
                await fetch(`${API_URL}/products/${id}`, {
                    method: 'DELETE',
                    headers: { 'Authorization': `Bearer ${token}` }
                });
                Swal.fire('Terhapus!', 'Produk telah dihapus.', 'success');
                loadProducts();
            }
        }

        // UI Helpers
        const modal = document.getElementById('productModal');
        function openModal(mode) {
            if (mode === 'create') {
                document.getElementById('productForm').reset();
                document.getElementById('productId').value = '';
                document.getElementById('modalTitle').innerText = 'Tambah Produk';
                document.getElementById('imageHelp').innerText = '*Wajib upload gambar untuk produk baru';
            }
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }
        function closeModal() {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
        function logout() {
            localStorage.removeItem('jwt_token');
            window.location.href = '/login';
        }

        // Jalankan saat load
        initAdmin();
    </script>
</body>
</html>
