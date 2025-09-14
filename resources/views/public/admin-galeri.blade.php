<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Galeri - Admin Dashboard</title>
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

                <a href="{{ route('admin.produk') }}" class="flex items-center px-4 py-3 text-white hover:bg-blue-700">
                    <i class="fas fa-box mr-3"></i>
                    Kelola Produk Unggulan
                </a>

                <a href="{{ route('admin.galeri') }}" class="flex items-center px-4 py-3 text-white bg-blue-700">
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
                    <h1 class="text-2xl font-semibold text-gray-900">Kelola Galeri</h1>
                    <div class="flex items-center space-x-4">
                        <button id="add-galeri-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-plus mr-2"></i>Tambah Foto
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
                            <div class="p-3 rounded-full bg-blue-500 bg-opacity-75">
                                <i class="fas fa-images text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Foto</p>
                                <p id="total-galeri" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-500 bg-opacity-75">
                                <i class="fas fa-eye text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Foto Populer</p>
                                <p id="foto-populer" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-500 bg-opacity-75">
                                <i class="fas fa-calendar text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Bulan Ini</p>
                                <p id="galeri-bulan-ini" class="text-2xl font-bold text-gray-900">-</p>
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
                                       placeholder="Cari foto..." 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <input type="month" 
                                       id="month-filter" 
                                       class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                            <div>
                                <button id="reset-filter" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                                    Reset
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Galeri Grid -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Foto Galeri</h3>
                    </div>
                    <div class="p-6">
                        <div id="galeri-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                            <!-- Loading state -->
                            <div class="col-span-full text-center py-8">
                                <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
                                <p class="mt-2 text-gray-500">Memuat data...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>

    <!-- Add Galeri Modal -->
    <div id="add-galeri-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-10 mx-auto p-5 border w-full max-w-2xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Foto Galeri</h3>
                    <button id="close-add-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <form id="galeri-form" class="mt-6 space-y-6">
                    <!-- Judul -->
                    <div>
                        <label for="judul" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="judul" 
                               name="judul" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: Gotong Royong Membersihkan Sungai">
                    </div>
                    
                    <!-- Deskripsi -->
                    <div>
                        <label for="deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea id="deskripsi" 
                                  name="deskripsi" 
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                  placeholder="Ceritakan tentang foto ini, kegiatan yang terjadi, dll."></textarea>
                    </div>
                    
                    <!-- Tanggal -->
                    <div>
                        <label for="tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="tanggal" 
                               name="tanggal" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Upload Foto -->
                    <div>
                        <label for="foto" class="block text-sm font-medium text-gray-700 mb-2">
                            File Foto <span class="text-red-500">*</span>
                        </label>
                        <div class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-gray-300 border-dashed rounded-md hover:border-gray-400 transition-colors">
                            <div class="space-y-1 text-center">
                                <div id="photo-preview" class="hidden">
                                    <img id="preview-image" src="" alt="Preview" class="mx-auto h-32 w-32 object-cover rounded-lg">
                                </div>
                                <div id="upload-placeholder">
                                    <i class="fas fa-cloud-upload-alt text-gray-400 text-2xl"></i>
                                    <div class="flex text-sm text-gray-600">
                                        <label for="foto" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Upload foto</span>
                                            <input id="foto" name="foto" type="file" accept="image/*" required class="sr-only">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 5MB</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                id="cancel-add-galeri"
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </button>
                        <button type="submit" 
                                id="submit-galeri-btn"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="submit-text">Simpan Foto</span>
                            <i id="submit-spinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Galeri Modal -->
    <div id="edit-galeri-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-5 mx-auto p-5 border w-full max-w-3xl shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Edit Foto Galeri</h3>
                    <button id="close-edit-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <form id="edit-galeri-form" class="mt-6 space-y-6">
                    <input type="hidden" id="edit-galeri-id">
                    
                    <!-- Judul -->
                    <div>
                        <label for="edit_judul" class="block text-sm font-medium text-gray-700 mb-2">
                            Judul Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="edit_judul" 
                               name="judul" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Deskripsi -->
                    <div>
                        <label for="edit_deskripsi" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi
                        </label>
                        <textarea id="edit_deskripsi" 
                                  name="deskripsi" 
                                  rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                    </div>
                    
                    <!-- Tanggal -->
                    <div>
                        <label for="edit_tanggal" class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal Foto <span class="text-red-500">*</span>
                        </label>
                        <input type="date" 
                               id="edit_tanggal" 
                               name="tanggal" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Current Photo & Upload New Photo -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Foto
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
                                        <label for="edit_foto" class="relative cursor-pointer bg-white rounded-md font-medium text-blue-600 hover:text-blue-500 focus-within:outline-none">
                                            <span>Upload foto baru</span>
                                            <input id="edit_foto" name="foto" type="file" accept="image/*" class="sr-only">
                                        </label>
                                        <p class="pl-1">atau drag and drop</p>
                                    </div>
                                    <p class="text-xs text-gray-500">PNG, JPG, GIF hingga 5MB</p>
                                    <p class="text-xs text-blue-600 mt-1">Kosongkan jika tidak ingin mengubah foto</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                id="cancel-edit-galeri"
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </button>
                        <button type="submit" 
                                id="submit-edit-btn"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="edit-submit-text">Update Foto</span>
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
                <h3 class="text-lg font-medium text-gray-900 mt-4">Hapus Foto</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin menghapus foto "<span id="delete-galeri-title"></span>"? 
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

    <!-- View Modal -->
    <div id="view-modal" class="hidden fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4">
        <div class="max-w-4xl w-full">
            <div class="relative">
                <button id="close-view-modal" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                    <i class="fas fa-times text-2xl"></i>
                </button>
                <img id="view-image" src="" alt="" class="w-full max-h-screen object-contain">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                    <h3 id="view-title" class="text-white text-xl font-bold mb-2"></h3>
                    <p id="view-description" class="text-gray-300"></p>
                    <p id="view-date" class="text-gray-400 text-sm mt-2"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="fixed top-4 right-4 transform translate-x-full transition-transform duration-300 z-50">
        <div class="bg-white border border-gray-200 rounded-lg shadow-lg p-4 min-w-80">
            <div class="flex items-center">
                <div id="toast-icon" class="flex-shrink-0 mr-3">
                    <i class="fas fa-info-circle text-blue-500"></i>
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
        let allGaleri = [];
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
                icon.innerHTML = '<i class="fas fa-info-circle text-blue-500"></i>';
            }
            
            messageEl.textContent = message;
            toast.classList.remove('translate-x-full');
            toast.classList.add('translate-x-0');
            
            setTimeout(() => {
                toast.classList.remove('translate-x-0');
                toast.classList.add('translate-x-full');
            }, 3000);
        }

        // Load galeri data
        async function loadGaleri() {
            const token = checkAuth();
            if (!token) return;

            try {
                const response = await fetch('/api/admin/galeri', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    allGaleri = data.data;
                    displayGaleri(allGaleri);
                    updateStats();
                } else {
                    showToast('Gagal memuat data galeri', 'error');
                }
            } catch (error) {
                console.error('Error loading galeri:', error);
                showToast('Terjadi kesalahan saat memuat data', 'error');
            }
        }

        // Display galeri in grid
        function displayGaleri(galeriList) {
            const grid = document.getElementById('galeri-grid');
            
            if (galeriList.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-8">
                        <i class="fas fa-images text-gray-300 text-4xl mb-4"></i>
                        <p class="text-gray-500">Belum ada foto di galeri</p>
                        <button onclick="openAddModal()" class="text-blue-600 hover:text-blue-800 font-medium mt-2">
                            Tambah Foto Pertama →
                        </button>
                    </div>
                `;
                return;
            }

            grid.innerHTML = galeriList.map(item => `
                <div class="bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition">
                    <div class="relative group">
                        <img src="/uploads/galeri/${item.foto}" 
                             alt="${item.judul}" 
                             class="w-full h-48 object-cover cursor-pointer"
                             onclick="openViewModal('${item.id}', '${item.foto}', '${item.judul}', '${item.deskripsi || ''}', '${item.tanggal}')">
                        
                        <!-- Overlay saat hover -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                        </div>
                        
                        <!-- Admin controls -->
                        <div class="absolute top-2 right-2 space-x-1">
                            <button onclick="openEditModal('${item.id}')" 
                                    class="bg-blue-600 text-white p-2 rounded hover:bg-blue-700">
                                <i class="fas fa-edit text-xs"></i>
                            </button>
                            <button onclick="openDeleteModal('${item.id}', '${item.judul}')" 
                                    class="bg-red-600 text-white p-2 rounded hover:bg-red-700">
                                <i class="fas fa-trash text-xs"></i>
                            </button>
                        </div>
                        
                        <!-- ID Badge -->
                        <div class="absolute top-2 left-2">
                            <span class="bg-blue-600 text-white text-xs px-2 py-1 rounded font-mono">
                                ${item.id}
                            </span>
                        </div>
                    </div>
                    
                    <div class="p-4">
                        <h3 class="font-bold text-gray-900 mb-2 line-clamp-2">${item.judul}</h3>
                        ${item.deskripsi ? `
                            <p class="text-gray-600 text-sm mb-2 line-clamp-2">${item.deskripsi}</p>
                        ` : ''}
                        <p class="text-gray-500 text-xs">
                            <i class="fas fa-calendar mr-1"></i>
                            ${new Date(item.tanggal).toLocaleDateString('id-ID', { 
                                year: 'numeric', 
                                month: 'long', 
                                day: 'numeric' 
                            })}
                        </p>
                        <p class="text-gray-400 text-xs mt-1">
                            <i class="fas fa-clock mr-1"></i>
                            Ditambahkan ${new Date(item.created_at).toLocaleDateString('id-ID')}
                        </p>
                    </div>
                </div>
            `).join('');
        }

        // Update statistics
        function updateStats() {
            document.getElementById('total-galeri').textContent = allGaleri.length;
            
            // Foto populer (simulasi berdasarkan yang terbaru)
            const recentPhotos = allGaleri.filter(item => {
                const photoDate = new Date(item.created_at);
                const weekAgo = new Date();
                weekAgo.setDate(weekAgo.getDate() - 7);
                return photoDate >= weekAgo;
            });
            document.getElementById('foto-populer').textContent = recentPhotos.length;
            
            // Galeri bulan ini
            const thisMonth = new Date().getMonth();
            const thisYear = new Date().getFullYear();
            const thisMonthGaleri = allGaleri.filter(item => {
                const createdDate = new Date(item.created_at);
                return createdDate.getMonth() === thisMonth && createdDate.getFullYear() === thisYear;
            });
            document.getElementById('galeri-bulan-ini').textContent = thisMonthGaleri.length;
        }

        // Search and filter
        function filterGaleri() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            const selectedMonth = document.getElementById('month-filter').value;
            
            let filteredGaleri = allGaleri;
            
            if (searchTerm) {
                filteredGaleri = filteredGaleri.filter(item => 
                    item.judul.toLowerCase().includes(searchTerm) ||
                    (item.deskripsi && item.deskripsi.toLowerCase().includes(searchTerm))
                );
            }
            
            if (selectedMonth) {
                filteredGaleri = filteredGaleri.filter(item => 
                    item.tanggal.startsWith(selectedMonth)
                );
            }
            
            displayGaleri(filteredGaleri);
        }

        // Add galeri modal functions
        function openAddModal() {
            document.getElementById('add-galeri-modal').classList.remove('hidden');
            // Reset form
            document.getElementById('galeri-form').reset();
            document.getElementById('photo-preview').classList.add('hidden');
            document.getElementById('upload-placeholder').classList.remove('hidden');
            
            // Set default date to today
            document.getElementById('tanggal').value = new Date().toISOString().split('T')[0];
        }

        function closeAddModal() {
            document.getElementById('add-galeri-modal').classList.add('hidden');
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
                    // Validate file size (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        showToast('Ukuran file terlalu besar. Maksimal 5MB.', 'error');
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

        // Edit galeri modal functions
        function openEditModal(id) {
            const galeri = allGaleri.find(g => g.id === id);
            if (!galeri) return;

            currentEditId = id;
            
            // Fill form with current data
            document.getElementById('edit-galeri-id').value = galeri.id;
            document.getElementById('edit_judul').value = galeri.judul;
            document.getElementById('edit_deskripsi').value = galeri.deskripsi || '';
            document.getElementById('edit_tanggal').value = galeri.tanggal;
            
            // Display current photo
            const currentPhotoDisplay = document.getElementById('current-photo-display');
            currentPhotoDisplay.innerHTML = `
                <div class="flex items-center space-x-4">
                    <img src="/uploads/galeri/${galeri.foto}" 
                         alt="${galeri.judul}" 
                         class="h-24 w-24 object-cover rounded-lg">
                    <div>
                        <p class="font-medium text-gray-900">${galeri.judul}</p>
                        <p class="text-sm text-gray-500">ID: ${galeri.id}</p>
                        <p class="text-xs text-gray-400">${new Date(galeri.tanggal).toLocaleDateString('id-ID')}</p>
                    </div>
                </div>
            `;
            
            // Reset file upload preview
            document.getElementById('edit-photo-preview').classList.add('hidden');
            document.getElementById('edit-upload-placeholder').classList.remove('hidden');
            document.getElementById('edit_foto').value = '';
            
            document.getElementById('edit-galeri-modal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('edit-galeri-modal').classList.add('hidden');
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
                    // Validate file size (5MB)
                    if (file.size > 5 * 1024 * 1024) {
                        showToast('Ukuran file terlalu besar. Maksimal 5MB.', 'error');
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

        // View modal functions
        function openViewModal(id, foto, judul, deskripsi, tanggal) {
            document.getElementById('view-image').src = `/uploads/galeri/${foto}`;
            document.getElementById('view-title').textContent = judul;
            document.getElementById('view-description').textContent = deskripsi;
            document.getElementById('view-date').textContent = new Date(tanggal).toLocaleDateString('id-ID', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            document.getElementById('view-modal').classList.remove('hidden');
        }

        function closeViewModal() {
            document.getElementById('view-modal').classList.add('hidden');
        }

        // Submit add galeri form
        async function submitGaleriForm(e) {
            e.preventDefault();
            
            const token = checkAuth();
            if (!token) return;

            const submitBtn = document.getElementById('submit-galeri-btn');
            const submitText = document.getElementById('submit-text');
            const submitSpinner = document.getElementById('submit-spinner');

            // Show loading state
            submitBtn.disabled = true;
            submitText.textContent = 'Menyimpan...';
            submitSpinner.classList.remove('hidden');

            try {
                const formData = new FormData();
                // ID akan digenerate otomatis di backend, tidak perlu dikirim
                formData.append('judul', document.getElementById('judul').value);
                formData.append('deskripsi', document.getElementById('deskripsi').value);
                formData.append('tanggal', document.getElementById('tanggal').value);

                const fotoFile = document.getElementById('foto').files[0];
                if (fotoFile) {
                    formData.append('foto', fotoFile);
                }

                const response = await fetch('/api/admin/galeri', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast(`Foto berhasil ditambahkan dengan ID: ${data.data.id}!`, 'success');
                    closeAddModal();
                    loadGaleri(); // Reload data
                } else {
                    showToast(data.message || 'Gagal menambahkan foto', 'error');
                }
            } catch (error) {
                console.error('Error adding galeri:', error);
                showToast('Terjadi kesalahan saat menyimpan', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitText.textContent = 'Simpan Foto';
                submitSpinner.classList.add('hidden');
            }
        }

        // Submit edit galeri form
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
                formData.append('judul', document.getElementById('edit_judul').value);
                formData.append('deskripsi', document.getElementById('edit_deskripsi').value);
                formData.append('tanggal', document.getElementById('edit_tanggal').value);

                const fotoFile = document.getElementById('edit_foto').files[0];
                if (fotoFile) {
                    formData.append('foto', fotoFile);
                }

                const response = await fetch(`/api/admin/galeri/${currentEditId}`, {
                    method: 'POST', // Using POST because Laravel doesn't handle PUT with files well
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    },
                    body: formData
                });

                const data = await response.json();

                if (data.success) {
                    showToast('Foto berhasil diupdate!', 'success');
                    closeEditModal();
                    loadGaleri(); // Reload data
                } else {
                    showToast(data.message || 'Gagal mengupdate foto', 'error');
                }
            } catch (error) {
                console.error('Error updating galeri:', error);
                showToast('Terjadi kesalahan saat mengupdate', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitText.textContent = 'Update Foto';
                submitSpinner.classList.add('hidden');
            }
        }

        // Delete modal functions
        function openDeleteModal(id, title) {
            currentDeleteId = id;
            document.getElementById('delete-galeri-title').textContent = title;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            currentDeleteId = null;
        }

        // Delete galeri
        async function deleteGaleri() {
            if (!currentDeleteId) return;
            
            const token = checkAuth();
            if (!token) return;

            try {
                const response = await fetch(`/api/admin/galeri/${currentDeleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    showToast('Foto berhasil dihapus', 'success');
                    closeDeleteModal();
                    loadGaleri(); // Reload data
                } else {
                    showToast(data.message || 'Gagal menghapus foto', 'error');
                }
            } catch (error) {
                console.error('Error deleting galeri:', error);
                showToast('Terjadi kesalahan saat menghapus', 'error');
            }
        }

        // Reset filter
        function resetFilter() {
            document.getElementById('search-input').value = '';
            document.getElementById('month-filter').value = '';
            displayGaleri(allGaleri);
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
        document.getElementById('add-galeri-btn').addEventListener('click', openAddModal);
        document.getElementById('close-add-modal').addEventListener('click', closeAddModal);
        document.getElementById('cancel-add-galeri').addEventListener('click', closeAddModal);
        document.getElementById('galeri-form').addEventListener('submit', submitGaleriForm);
        
        document.getElementById('close-edit-modal').addEventListener('click', closeEditModal);
        document.getElementById('cancel-edit-galeri').addEventListener('click', closeEditModal);
        document.getElementById('edit-galeri-form').addEventListener('submit', submitEditForm);
        
        document.getElementById('close-view-modal').addEventListener('click', closeViewModal);
        
        document.getElementById('search-input').addEventListener('input', filterGaleri);
        document.getElementById('month-filter').addEventListener('change', filterGaleri);
        document.getElementById('reset-filter').addEventListener('click', resetFilter);
        
        document.getElementById('confirm-delete').addEventListener('click', deleteGaleri);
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

        // CSS untuk line-clamp
        const style = document.createElement('style');
        style.textContent = `
            .line-clamp-2 {
                display: -webkit-box;
                -webkit-line-clamp: 2;
                -webkit-box-orient: vertical;
                overflow: hidden;
            }
        `;
        document.head.appendChild(style);

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', loadGaleri);
    </script>
</body>
</html>