<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Produk Unggulan - Admin Panel</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-gray-100">
    <div class="flex">
        <!-- Sidebar -->
        <div class="w-64 bg-blue-800 min-h-screen">
            <div class="p-4">
                <h2 class="text-white text-xl font-bold">Admin Panel</h2>
                <p class="text-blue-200 text-sm">Website Desa</p>
            </div>
            
            <nav class="mt-8">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-white hover:bg-blue-700">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    Dashboard
                </a>
                
                <a href="{{ route('admin.umkm') }}" class="flex items-center px-4 py-3 text-white hover:bg-blue-700">
                    <i class="fas fa-store mr-3"></i>
                    Kelola UMKM
                </a>
                
                <a href="{{ route('admin.produk') }}" class="flex items-center px-4 py-3 text-white bg-blue-700">
                    <i class="fas fa-box mr-3"></i>
                    Kelola Produk Unggulan
                </a>

                <a href="{{ route('admin.galeri') }}" class="flex items-center px-4 py-3 text-white hover:bg-blue-700">
                    <i class="fas fa-images mr-3"></i>
                    Kelola Galeri
                </a>

                <a href="{{ route('admin.pengguna') }}" class="flex items-center px-4 py-3 text-white hover:bg-blue-700">
                    <i class="fas fa-users mr-3"></i>
                    Kelola Pengguna
                </a>

                <div class="border-t border-blue-700 mt-4 pt-4">
                    <button id="logout-btn" class="flex items-center px-4 py-3 text-white hover:bg-blue-700 w-full text-left">
                        <i class="fas fa-sign-out-alt mr-3"></i>
                        Logout
                    </button>
                </div>
            </nav>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1">
            <!-- Header -->
            <header class="bg-white shadow-sm border-b border-gray-200">
                <div class="flex items-center justify-between px-6 py-4">
                    <h1 class="text-2xl font-semibold text-gray-900">Kelola Produk Unggulan</h1>
                    <div class="flex items-center space-x-4">
                        <button id="add-produk-btn" class="bg-purple-600 text-white px-4 py-2 rounded-lg hover:bg-purple-700 transition">
                            <i class="fas fa-plus mr-2"></i>Tambah Produk
                        </button>
                        <span class="text-gray-600">Halo, <span id="admin-name">Admin</span></span>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-6">
                <!-- Stats -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-500 bg-opacity-75">
                                <i class="fas fa-star text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Produk</p>
                                <p id="total-produk" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-500 bg-opacity-75">
                                <i class="fas fa-utensils text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Kategori</p>
                                <p id="total-kategori" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-orange-500 bg-opacity-75">
                                <i class="fas fa-calendar text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Bulan Ini</p>
                                <p id="produk-bulan-ini" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search & Filter -->
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text" 
                                       id="search-input" 
                                       placeholder="Cari produk..." 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                            </div>
                            <div>
                                <select id="kategori-filter" class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500">
                                    <option value="">Semua Kategori</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Produk Table -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Produk Unggulan</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Produk</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kategori</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Kontak</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="produk-table-body" class="bg-white divide-y divide-gray-200">
                                <!-- Loading state -->
                                <tr>
                                    <td colspan="5" class="px-6 py-8 text-center">
                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-purple-600 mx-auto"></div>
                                        <p class="mt-2 text-gray-500">Memuat data...</p>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Produk Modal -->
    <div id="add-produk-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Produk Unggulan</h3>
                    <button id="close-add-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <form id="produk-form" class="mt-6 space-y-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Produk -->
                        <div class="md:col-span-2">
                            <label for="nama_produk" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="nama_produk" 
                                   name="nama_produk" 
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                   placeholder="Contoh: Kerupuk Udang Spesial">
                        </div>
                        
                        <!-- Kategori -->
                        <div>
                            <label for="kategori" class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select id="kategori" 
                                    name="kategori" 
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                <option value="">Pilih Kategori</option>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="kerajinan">Kerajinan</option>
                                <option value="pertanian">Pertanian</option>
                                <option value="peternakan">Peternakan</option>
                                <option value="perdagangan">Perdagangan</option>
                                <option value="fashion">Fashion & Pakaian</option>
                                <option value="teknologi">Teknologi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- Nomor Kontak -->
                        <div>
                            <label for="nomor_kontak" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Kontak
                            </label>
                            <input type="tel" 
                                   id="nomor_kontak" 
                                   name="nomor_kontak"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                   placeholder="Contoh: 081234567890">
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Produk <span class="text-red-500">*</span>
                        </label>
                        <textarea id="deskripsi" 
                                  name="deskripsi" 
                                  required
                                  rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"
                                  placeholder="Ceritakan tentang produk unggulan ini, keunggulan, cara pembuatan, dll."></textarea>
                    </div>
                    
                    <!-- Upload Foto -->
                    <div>
                        <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                            Foto Produk
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <div id="photo-preview" class="hidden">
                                    <img id="preview-image" src="" alt="Preview" class="mx-auto h-24 w-24 object-cover rounded-lg">
                                </div>
                                <div id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl"></i>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="foto" class="relative cursor-pointer bg-white rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none">
                                            <span>Upload foto</span>
                                            <input id="foto" name="foto" type="file" accept="image/*" class="sr-only">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                id="cancel-add-produk"
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Batal
                        </button>
                        <button type="submit" 
                                id="submit-produk-btn"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="submit-text">Simpan Produk</span>
                            <i id="submit-spinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Produk Modal -->
    <div id="edit-produk-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-5 mx-auto p-5 border w-full max-w-4xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Edit Produk Unggulan</h3>
                    <button id="close-edit-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <form id="edit-produk-form" class="mt-6 space-y-6">
                    <input type="hidden" id="edit-produk-id">
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Nama Produk -->
                        <div class="md:col-span-2">
                            <label for="edit_nama_produk" class="block text-sm font-medium text-gray-700 mb-2">
                                Nama Produk <span class="text-red-500">*</span>
                            </label>
                            <input type="text" 
                                   id="edit_nama_produk" 
                                   name="nama_produk" 
                                   required
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        </div>
                        
                        <!-- Kategori -->
                        <div>
                            <label for="edit_kategori" class="block text-sm font-medium text-gray-700 mb-2">
                                Kategori <span class="text-red-500">*</span>
                            </label>
                            <select id="edit_kategori" 
                                    name="kategori" 
                                    required
                                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                                <option value="">Pilih Kategori</option>
                                <option value="makanan">Makanan</option>
                                <option value="minuman">Minuman</option>
                                <option value="kerajinan">Kerajinan</option>
                                <option value="pertanian">Pertanian</option>
                                <option value="peternakan">Peternakan</option>
                                <option value="perdagangan">Perdagangan</option>
                                <option value="fashion">Fashion & Pakaian</option>
                                <option value="teknologi">Teknologi</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <!-- Nomor Kontak -->
                        <div>
                            <label for="edit_nomor_kontak" class="block text-sm font-medium text-gray-700 mb-2">
                                Nomor Kontak
                            </label>
                            <input type="tel" 
                                   id="edit_nomor_kontak" 
                                   name="nomor_kontak"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500">
                        </div>
                    </div>
                    
                    <!-- Deskripsi -->
                    <div>
                        <label for="edit_deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi Produk <span class="text-red-500">*</span>
                        </label>
                        <textarea id="edit_deskripsi" 
                                  name="deskripsi" 
                                  required
                                  rows="4"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500"></textarea>
                    </div>
                    
                    <!-- Current Photo & Upload New Photo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Foto Produk
                        </label>
                        
                        <!-- Current Photo Display -->
                        <div id="current-photo-container" class="mb-4">
                            <p class="text-sm text-gray-600 mb-2">Foto saat ini:</p>
                            <div id="current-photo-display" class="border rounded-lg p-4 bg-gray-50">
                                <!-- Current photo will be displayed here -->
                            </div>
                        </div>
                        
                        <!-- Upload New Photo -->
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <div id="edit-photo-preview" class="hidden">
                                    <img id="edit-preview-image" src="" alt="Preview" class="mx-auto h-32 w-32 object-cover rounded-lg">
                                    <p class="text-sm text-gray-600 mt-2">Foto baru (belum disimpan)</p>
                                </div>
                                <div id="edit-upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl"></i>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="edit_foto" class="relative cursor-pointer bg-white rounded-md font-medium text-purple-600 hover:text-purple-500 focus-within:outline-none">
                                            <span>Upload foto baru</span>
                                            <input id="edit_foto" name="foto" type="file" accept="image/*" class="sr-only">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 2MB</p>
                                    <p class="text-xs text-purple-600 mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                id="cancel-edit-produk"
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500">
                            Batal
                        </button>
                        <button type="submit" 
                                id="submit-edit-btn"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="edit-submit-text">Update Produk</span>
                            <i id="edit-submit-spinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div id="delete-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-100">
                    <i class="fas fa-exclamation-triangle text-red-600 text-xl"></i>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mt-4">Hapus Produk Unggulan</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin menghapus produk "<span id="delete-produk-name"></span>"? 
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="items-center px-4 py-3">
                    <button id="confirm-delete" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-300">
                        Hapus
                    </button>
                    <button id="cancel-delete" class="px-4 py-2 bg-gray-300 text-gray-900 text-base font-medium rounded-md w-24 hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
                        Batal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-4 right-4 transform translate-x-full transition-transform duration-300 z-50">
        <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-4 min-w-80">
            <div class="flex items-center">
                <div id="toast-icon" class="flex-shrink-0 mr-3">
                    <i class="fas fa-info-circle text-purple-500"></i>
                </div>
                <div class="flex-1">
                    <p id="toast-message" class="text-sm font-medium text-gray-900"></p>
                </div>
                <button id="toast-close" class="flex-shrink-0 ml-4 text-gray-400 hover:text-gray-600">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
    </div>

    <script>
        let allProduk = [];
        let currentDeleteId = null;
        let currentEditId = null;

        // Check authentication
        function checkAuth() {
            const token = localStorage.getItem('admin_token');
            if (!token) {
                window.location.href = 'login.html';
                return false;
            }
            return token;
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            const icon = document.getElementById('toast-icon');
            const messageEl = document.getElementById('toast-message');
            
            if (type === 'success') {
                icon.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
            } else if (type === 'error') {
                icon.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
            } else {
                icon.innerHTML = '<i class="fas fa-info-circle text-purple-500"></i>';
            }
            
            messageEl.textContent = message;
            toast.classList.remove('translate-x-full');
            toast.classList.add('translate-x-0');
            
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
            }, 3000);
        }

        // Load Produk data
        async function loadProduk() {
            const token = checkAuth();
            if (!token) return;

            try {
                const response = await fetch('/api/admin/produk-unggulan', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    allProduk = data.data;
                    displayProduk(allProduk);
                    updateStats();
                    loadKategori();
                } else {
                    showToast('Gagal memuat data produk', 'error');
                }
            } catch (error) {
                console.error('Error loading Produk:', error);
                showToast('Terjadi kesalahan saat memuat data', 'error');
            }
        }

        // Display Produk in table
        function displayProduk(produkList) {
            const tbody = document.getElementById('produk-table-body');
            
            if (produkList.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="px-6 py-8 text-center">
                            <i class="fas fa-star text-gray-300 text-4xl mb-4"></i>
                            <p class="text-gray-500">Belum ada produk unggulan yang terdaftar</p>
                            <button id="add-first-produk" class="text-purple-600 hover:text-purple-800 font-medium">
                                Tambah Produk Pertama →
                            </button>
                        </td>
                    </tr>
                `;
                
                // Add event listener for the first produk button
                const addFirstBtn = document.getElementById('add-first-produk');
                if (addFirstBtn) {
                    addFirstBtn.addEventListener('click', openAddModal);
                }
                return;
            }

            tbody.innerHTML = produkList.map(produk => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            ${produk.foto ? 
                                `<img src="/uploads/produk/${produk.foto}" alt="${produk.nama_produk}" class="h-10 w-10 rounded-lg object-cover mr-3">` : 
                                `<div class="h-10 w-10 rounded-lg bg-purple-200 flex items-center justify-center mr-3">
                                    <i class="fas fa-star text-purple-400"></i>
                                </div>`
                            }
                            <div>
                                <div class="text-sm font-medium text-gray-900">${produk.nama_produk}</div>
                                <div class="text-sm text-gray-500">${produk.deskripsi ? produk.deskripsi.substring(0, 50) + '...' : ''}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ${getKategoriColor(produk.kategori)}">
                            ${produk.kategori ? produk.kategori.charAt(0).toUpperCase() + produk.kategori.slice(1) : 'Umum'}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${produk.nomor_kontak ? `<a href="tel:${produk.nomor_kontak}" class="text-purple-600 hover:text-purple-900">${produk.nomor_kontak}</a>` : '-'}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${new Date(produk.created_at).toLocaleDateString('id-ID')}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button onclick="openEditModal('${produk.id}')" class="text-purple-600 hover:text-purple-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button onclick="openDeleteModal('${produk.id}', '${produk.nama_produk}')" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-trash"></i>
                            </button>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Get kategori color
        function getKategoriColor(kategori) {
            const colors = {
                'makanan': 'bg-green-100 text-green-800',
                'minuman': 'bg-blue-100 text-blue-800',
                'kerajinan': 'bg-orange-100 text-orange-800',
                'pertanian': 'bg-yellow-100 text-yellow-800',
                'peternakan': 'bg-pink-100 text-pink-800',
                'perdagangan': 'bg-indigo-100 text-indigo-800',
                'fashion': 'bg-purple-100 text-purple-800',
                'teknologi': 'bg-gray-100 text-gray-800',
                'lainnya': 'bg-gray-100 text-gray-800'
            };
            return colors[kategori] || colors['lainnya'];
        }

        // Update statistics
        function updateStats() {
            document.getElementById('total-produk').textContent = allProduk.length;
            
            const categories = [...new Set(allProduk.map(produk => produk.kategori))];
            document.getElementById('total-kategori').textContent = categories.length;
            
            const thisMonth = new Date().getMonth();
            const thisYear = new Date().getFullYear();
            const thisMonthProduk = allProduk.filter(produk => {
                const createdDate = new Date(produk.created_at);
                return createdDate.getMonth() === thisMonth && createdDate.getFullYear() === thisYear;
            });
            document.getElementById('produk-bulan-ini').textContent = thisMonthProduk.length;
        }

        // Load categories for filter
        function loadKategori() {
            const categories = [...new Set(allProduk.map(produk => produk.kategori))];
            const select = document.getElementById('kategori-filter');
            
            // Clear existing options except "Semua Kategori"
            while (select.children.length > 1) {
                select.removeChild(select.lastChild);
            }
            
            categories.forEach(kategori => {
                const option = document.createElement('option');
                option.value = kategori;
                option.textContent = kategori.charAt(0).toUpperCase() + kategori.slice(1);
                select.appendChild(option);
            });
        }

        // Search and filter
        function filterProduk() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const selectedKategori = document.getElementById('kategori-filter').value;
            
            let filteredProduk = allProduk;
            
            if (searchTerm) {
                filteredProduk = filteredProduk.filter(produk => 
                    produk.nama_produk.toLowerCase().includes(searchTerm) ||
                    (produk.deskripsi && produk.deskripsi.toLowerCase().includes(searchTerm))
                );
            }
            
            if (selectedKategori) {
                filteredProduk = filteredProduk.filter(produk => produk.kategori === selectedKategori);
            }
            
            displayProduk(filteredProduk);
        }

        // Add Produk modal functions
        function openAddModal() {
            document.getElementById('add-produk-modal').classList.remove('hidden');
            // Reset form
            document.getElementById('produk-form').reset();
            document.getElementById('photo-preview').classList.add('hidden');
            document.getElementById('upload-placeholder').classList.remove('hidden');
        }

        function closeAddModal() {
            document.getElementById('add-produk-modal').classList.add('hidden');
        }

        // Handle file upload preview
        function handleFilePreview() {
            const fileInput = document.getElementById('foto');
            const preview = document.getElementById('photo-preview');
            const placeholder = document.getElementById('upload-placeholder');
            const previewImage = document.getElementById('preview-image');

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        showToast('Ukuran file terlalu besar. Maksimal 2MB.', 'error');
                        return;
                    }

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        showToast('File harus berupa gambar.', 'error');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                }
            });
        }

        // Edit Produk modal functions
        function openEditModal(id) {
            const produk = allProduk.find(p => p.id === id);
            if (!produk) return;

            currentEditId = id;
            
            // Fill form with current data
            document.getElementById('edit-produk-id').value = produk.id;
            document.getElementById('edit_nama_produk').value = produk.nama_produk;
            document.getElementById('edit_kategori').value = produk.kategori;
            document.getElementById('edit_nomor_kontak').value = produk.nomor_kontak || '';
            document.getElementById('edit_deskripsi').value = produk.deskripsi || '';
            
            // Display current photo
            const currentPhotoDisplay = document.getElementById('current-photo-display');
            if (produk.foto) {
                currentPhotoDisplay.innerHTML = `
                    <div class="flex items-center space-x-4">
                        <img src="/uploads/produk/${produk.foto}" 
                             alt="${produk.nama_produk}" 
                             class="h-20 w-20 object-cover rounded-lg">
                        <div>
                            <p class="font-medium text-gray-900">${produk.nama_produk}</p>
                            <p class="text-sm text-gray-500">Foto saat ini</p>
                        </div>
                    </div>
                `;
            } else {
                currentPhotoDisplay.innerHTML = `
                    <div class="flex items-center space-x-4">
                        <div class="h-20 w-20 bg-purple-200 rounded-lg flex items-center justify-center">
                            <i class="fas fa-star text-purple-400 text-2xl"></i>
                        </div>
                        <div>
                            <p class="font-medium text-gray-900">${produk.nama_produk}</p>
                            <p class="text-sm text-gray-500">Belum ada foto</p>
                        </div>
                    </div>
                `;
            }
            
            // Reset file upload preview
            document.getElementById('edit-photo-preview').classList.add('hidden');
            document.getElementById('edit-upload-placeholder').classList.remove('hidden');
            document.getElementById('edit_foto').value = '';
            
            document.getElementById('edit-produk-modal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('edit-produk-modal').classList.add('hidden');
            currentEditId = null;
        }

        // Handle edit file upload preview
        function handleEditFilePreview() {
            const fileInput = document.getElementById('edit_foto');
            const preview = document.getElementById('edit-photo-preview');
            const placeholder = document.getElementById('edit-upload-placeholder');
            const previewImage = document.getElementById('edit-preview-image');

            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // Validate file size (2MB)
                    if (file.size > 2 * 1024 * 1024) {
                        showToast('Ukuran file terlalu besar. Maksimal 2MB.', 'error');
                        this.value = '';
                        return;
                    }

                    // Validate file type
                    if (!file.type.startsWith('image/')) {
                        showToast('File harus berupa gambar.', 'error');
                        this.value = '';
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = function(e) {
                        previewImage.src = e.target.result;
                        preview.classList.remove('hidden');
                        placeholder.classList.add('hidden');
                    };
                    reader.readAsDataURL(file);
                } else {
                    preview.classList.add('hidden');
                    placeholder.classList.remove('hidden');
                }
            });
        }

        // Submit produk form
        async function submitProdukForm(e) {
            e.preventDefault();
            
            const token = checkAuth();
            if (!token) return;

            const submitBtn = document.getElementById('submit-produk-btn');
            const submitText = document.getElementById('submit-text');
            const submitSpinner = document.getElementById('submit-spinner');

            // Show loading state
            submitBtn.disabled = true;
            submitText.textContent = 'Menyimpan...';
            submitSpinner.classList.remove('hidden');

            try {
                const formData = new FormData();
                formData.append('nama_produk', document.getElementById('nama_produk').value);
                formData.append('kategori', document.getElementById('kategori').value);
                formData.append('nomor_kontak', document.getElementById('nomor_kontak').value);
                formData.append('deskripsi', document.getElementById('deskripsi').value);

                const fotoFile = document.getElementById('foto').files[0];
                if (fotoFile) {
                    formData.append('foto', fotoFile);
                }

                const response = await fetch('/api/admin/produk-unggulan', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast('Produk berhasil ditambahkan!', 'success');
                    closeAddModal();
                    loadProduk(); // Reload data
                } else {
                    showToast(data.message || 'Gagal menambahkan produk', 'error');
                }
            } catch (error) {
                console.error('Error adding produk:', error);
                showToast('Terjadi kesalahan saat menyimpan', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitText.textContent = 'Simpan Produk';
                submitSpinner.classList.add('hidden');
            }
        }

        // Submit edit produk form
        async function submitEditForm(e) {
            e.preventDefault();
            
            const token = checkAuth();
            if (!token) return;

            const submitBtn = document.getElementById('submit-edit-btn');
            const submitText = document.getElementById('edit-submit-text');
            const submitSpinner = document.getElementById('edit-submit-spinner');

            // Show loading state
            submitBtn.disabled = true;
            submitText.textContent = 'Mengupdate...';
            submitSpinner.classList.remove('hidden');

            try {
                const formData = new FormData();
                formData.append('nama_produk', document.getElementById('edit_nama_produk').value);
                formData.append('kategori', document.getElementById('edit_kategori').value);
                formData.append('nomor_kontak', document.getElementById('edit_nomor_kontak').value);
                formData.append('deskripsi', document.getElementById('edit_deskripsi').value);

                const fotoFile = document.getElementById('edit_foto').files[0];
                if (fotoFile) {
                    formData.append('foto', fotoFile);
                }

                const response = await fetch(`/api/admin/produk-unggulan/${currentEditId}`, {
                    method: 'POST', // Using POST because Laravel doesn't handle PUT with files well
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast('Produk berhasil diupdate!', 'success');
                    closeEditModal();
                    loadProduk(); // Reload data
                } else {
                    showToast(data.message || 'Gagal mengupdate produk', 'error');
                }
            } catch (error) {
                console.error('Error updating produk:', error);
                showToast('Terjadi kesalahan saat mengupdate', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitText.textContent = 'Update Produk';
                submitSpinner.classList.add('hidden');
            }
        }

        // Delete modal functions
        function openDeleteModal(id, name) {
            currentDeleteId = id;
            document.getElementById('delete-produk-name').textContent = name;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            currentDeleteId = null;
        }

        // Delete produk
        async function deleteProduk() {
            if (!currentDeleteId) return;
            
            const token = checkAuth();
            if (!token) return;

            try {
                const response = await fetch(`/api/admin/produk-unggulan/${currentDeleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    showToast('Produk berhasil dihapus', 'success');
                    closeDeleteModal();
                    loadProduk(); // Reload data
                } else {
                    showToast(data.message || 'Gagal menghapus produk', 'error');
                }
            } catch (error) {
                console.error('Error deleting produk:', error);
                showToast('Terjadi kesalahan saat menghapus', 'error');
            }
        }

        // Logout function
        async function logout() {
            const token = localStorage.getItem('admin_token');
            
            try {
                await fetch('/api/admin/logout', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });
            } catch (error) {
                console.error('Logout error:', error);
            } finally {
                localStorage.removeItem('admin_token');
                localStorage.removeItem('admin_user');
                window.location.href = '/profil/beranda';
            }
        }

        // Event listeners
        document.getElementById('add-produk-btn').addEventListener('click', openAddModal);
        document.getElementById('close-add-modal').addEventListener('click', closeAddModal);
        document.getElementById('cancel-add-produk').addEventListener('click', closeAddModal);
        document.getElementById('produk-form').addEventListener('submit', submitProdukForm);
        
        document.getElementById('close-edit-modal').addEventListener('click', closeEditModal);
        document.getElementById('cancel-edit-produk').addEventListener('click', closeEditModal);
        document.getElementById('edit-produk-form').addEventListener('submit', submitEditForm);
        
        document.getElementById('search-input').addEventListener('input', filterProduk);
        document.getElementById('kategori-filter').addEventListener('change', filterProduk);
        document.getElementById('confirm-delete').addEventListener('click', deleteProduk);
        document.getElementById('cancel-delete').addEventListener('click', closeDeleteModal);
        document.getElementById('logout-btn').addEventListener('click', logout);
        document.getElementById('toast-close').addEventListener('click', () => {
            document.getElementById('toast').classList.add('translate-x-full');
        });

        // Initialize file preview handlers
        handleFilePreview();
        handleEditFilePreview();

        // Load admin name
        const adminUser = JSON.parse(localStorage.getItem('admin_user') || '{}');
        if (adminUser.name) {
            document.getElementById('admin-name').textContent = adminUser.name;
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', loadProduk);
    </script>
</body>
</html>