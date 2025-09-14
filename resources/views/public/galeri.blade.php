<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Galeri Desa - Website Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white min-h-screen flex flex-col">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <!-- Logo -->
                <div class="flex items-center">
                       <img src="/storage/gambar/Logo.png" alt="Logo Padukuhan Suru" class="h-12 w-12 object-contain">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">Website Padukuhan Suru</h1>
                        <p class="text-sm text-gray-600">Gunung Kidul, Yogyakarta</p>
                    </div>
                </div>
                
                <!-- Desktop Menu -->
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('profil.beranda') }}" class="text-gray-700 hover:text-blue-600 font-medium">Beranda</a>
                    <a href="{{ route('profil.desa') }}" class="text-gray-700 hover:text-blue-600 font-medium">Profil Desa</a>
                    <a href="{{ route('profil.umkm') }}" class="text-gray-700 hover:text-blue-600 font-medium">UMKM</a>
                    <a href="{{ route('profil.produk') }}" class="hover:text-blue-600 font-medium">Produk</a>
                    <a href="{{ route('profil.galeri') }}" class="text-blue-600 font-medium">Galeri</a>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-gray-700 hover:text-blue-600">
                        <i class="fas fa-bars text-xl"></i>
                    </button>
                </div>
                
                <!-- Admin Login -->
                <div class="hidden md:block">
                    <a href="{{ route('admin.login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-user mr-2"></i>Admin
                    </a>
                </div>
            </div>
            
            <!-- Mobile Menu -->
            <div id="mobile-menu" class="md:hidden hidden pb-4">
                <div class="space-y-2">
                    <a href="{{ route('profil.beranda') }}" class="text-gray-700 hover:text-blue-600 font-medium">Beranda</a>
                    <a href="{{ route('profil.desa') }}" class="text-gray-700 hover:text-blue-600 font-medium">Profil Desa</a>
                    <a href="{{ route('profil.umkm') }}" class="text-gray-700 hover:text-blue-600 font-medium">UMKM</a>
                    <a href="{{ route('profil.produk') }}" class="text-blue-600 font-medium">Produk</a>
                    <a href="{{ route('profil.galeri') }}" class="text-gray-700 hover:text-blue-600 font-medium">Galeri</a>
                    <a href="{{ route('admin.login') }}" class="block py-2 text-blue-600 font-medium">
                        <i class="fas fa-user mr-2"></i>Admin Login
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content Wrapper -->
    <main class="flex-1 flex flex-col">
        <!-- Header Section -->
        <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
            <div class="container mx-auto px-4">
                <div class="text-center">
                    <h1 class="text-4xl md:text-5xl font-bold mb-4">
                        Galeri Desa
                    </h1>
                    <p class="text-xl text-blue-100">
                        Dokumentasi kegiatan dan momen berharga di desa
                    </p>
                </div>
            </div>
        </section>

        <!-- Admin Controls (Hidden by default, shown when admin logged in) -->
        <section id="admin-controls" class="py-4 bg-gray-100 border-b hidden">
            <div class="container mx-auto px-4">
                <div class="flex justify-between items-center">
                    <h3 class="text-lg font-semibold text-gray-700">Panel Admin Galeri</h3>
                    <button id="btn-tambah-galeri" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        <i class="fas fa-plus mr-2"></i>Tambah Foto
                    </button>
                </div>
            </div>
        </section>

        <!-- Filter Section -->
        <section class="py-8 bg-white border-b">
            <div class="container mx-auto px-4">
                <div class="flex flex-col md:flex-row gap-4 items-center justify-between">
                    <!-- Search -->
                    <div class="flex-1 max-w-md">
                        <div class="relative">
                            <input type="text" 
                                   id="search-galeri" 
                                   placeholder="Cari foto..." 
                                   class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                        </div>
                    </div>
                    
                    <!-- Date Filter -->
                    <div class="flex gap-2">
                        <input type="month" 
                               id="filter-bulan" 
                               class="px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <button id="reset-filter" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 transition">
                            Reset
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <!-- Galeri Grid -->
        <section class="py-16 bg-gray-50 flex-1">
            <div class="container mx-auto px-4">
                <div id="galeri-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <!-- Loading state -->
                    <div class="col-span-full text-center py-16">
                        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                        <p class="mt-4 text-gray-500">Memuat galeri...</p>
                    </div>
                </div>
                
                <!-- No Results Message -->
                <div id="no-results" class="hidden text-center py-16">
                    <i class="fas fa-images text-gray-300 text-6xl mb-4"></i>
                    <h3 class="text-xl font-semibold text-gray-500 mb-2">Tidak ada foto ditemukan</h3>
                    <p class="text-gray-400">Coba gunakan kata kunci atau filter yang berbeda</p>
                </div>
            </div>
        </section>
    </main>

    <!-- Modal Form Galeri -->
    <div id="modal-galeri" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-lg max-w-md w-full max-h-screen overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 id="modal-title" class="text-xl font-bold text-gray-900">Tambah Foto Galeri</h3>
                    <button id="close-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <form id="form-galeri" enctype="multipart/form-data">
                    <input type="hidden" id="galeri-id" name="id">
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Judul *</label>
                        <input type="text" 
                               id="galeri-judul" 
                               name="judul" 
                               required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Deskripsi</label>
                        <textarea id="galeri-deskripsi" 
                                  name="deskripsi" 
                                  rows="3" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
                    </div>
                    
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto *</label>
                        <input type="file" 
                               id="galeri-foto" 
                               name="foto" 
                               accept="image/*" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, GIF. Max: 2MB</p>
                        
                        <!-- Preview foto lama saat edit -->
                        <div id="foto-preview" class="hidden mt-2">
                            <img id="preview-image" src="" alt="Preview" class="w-full h-32 object-cover rounded-lg">
                        </div>
                    </div>
                    
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal *</label>
                        <input type="date" 
                               id="galeri-tanggal" 
                               name="tanggal" 
                               required 
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    
                    <div class="flex gap-3">
                        <button type="submit" 
                                id="btn-simpan" 
                                class="flex-1 bg-blue-600 text-white py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-save mr-2"></i>Simpan
                        </button>
                        <button type="button" 
                                id="btn-batal" 
                                class="flex-1 bg-gray-300 text-gray-700 py-2 px-4 rounded-lg hover:bg-gray-400 transition">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal Lightbox -->
    <div id="modal-lightbox" class="hidden fixed inset-0 bg-black bg-opacity-90 z-50 flex items-center justify-center p-4">
        <div class="max-w-4xl w-full">
            <div class="relative">
                <button id="close-lightbox" class="absolute top-4 right-4 text-white hover:text-gray-300 z-10">
                    <i class="fas fa-times text-2xl"></i>
                </button>
                <img id="lightbox-image" src="" alt="" class="w-full max-h-screen object-contain">
                <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black to-transparent p-6">
                    <h3 id="lightbox-title" class="text-white text-xl font-bold mb-2"></h3>
                    <p id="lightbox-description" class="text-gray-300"></p>
                    <p id="lightbox-date" class="text-gray-400 text-sm mt-2"></p>
                </div>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12 mt-auto">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Website Desa</h3>
                    <p class="text-gray-400 mb-4">
                        Portal digital untuk informasi dan layanan desa yang transparan dan mudah diakses.
                    </p>
                    <div class="flex space-x-3">
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-facebook"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Menu Utama</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('profil.desa') }}" class="text-gray-400 hover:text-white">Profil Desa</a></li>
                        <li><a href="{{ route('profil.umkm') }}" class="text-gray-400 hover:text-white">UMKM</a></li>
                        <li><a href="{{ route('profil.produk') }}" class="text-gray-400 hover:text-white">Produk</a></li>
                        <li><a href="{{ route('profil.galeri') }}" class="text-gray-400 hover:text-white">Galeri</a></li>
                    </ul>
                </div>
                
                <!-- Services -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white">-</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">-</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white">-</a></li>
                        <li><a href="kontak.html" class="text-gray-400 hover:text-white">-</a></li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Jl. Raya Desa No. 123</p>
                        <p><i class="fas fa-phone mr-2"></i>(021) 1234-5678</p>
                        <p><i class="fas fa-envelope mr-2"></i>info@desa.go.id</p>
                        <p><i class="fas fa-clock mr-2"></i>08:00 - 16:00 WIB</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Website Desa. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        let allGaleri = [];
        let currentSearch = '';
        let currentMonth = '';
        let isAdmin = false; // Ganti dengan logika session admin yang sebenarnya

        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Check admin status and show/hide admin controls
        function checkAdminStatus() {
            // Simulasi cek admin - ganti dengan logika session yang sebenarnya
            const adminLoggedIn = localStorage.getItem('admin_logged_in') === 'true';
            if (adminLoggedIn) {
                isAdmin = true;
                document.getElementById('admin-controls').classList.remove('hidden');
            }
        }

        // Load galeri data from API
        async function loadGaleri() {
            try {
                const response = await fetch('/api/public/galeri');
                const data = await response.json();
                
                if (data.success) {
                    allGaleri = data.data;
                    displayGaleri(allGaleri);
                }
            } catch (error) {
                console.error('Error loading galeri:', error);
                document.getElementById('galeri-grid').innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                        <p class="text-gray-500">Gagal memuat galeri</p>
                    </div>
                `;
            }
        }

        function displayGaleri(galeriList) {
            const grid = document.getElementById('galeri-grid');
            
            if (galeriList.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-images text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada foto di galeri</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = galeriList.map(item => `
                <div class="galeri-item bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition cursor-pointer" 
                     data-id="${item.id}"
                     data-judul="${item.judul.toLowerCase()}" 
                     data-tanggal="${item.tanggal}">
                    
                    <div class="relative group">
                        <img src="/uploads/galeri/${item.foto}" 
                             alt="${item.judul}" 
                             class="w-full h-48 object-cover"
                             onclick="openLightbox('${item.id}', '${item.foto}', '${item.judul}', '${item.deskripsi || ''}', '${item.tanggal}')">
                        
                        <!-- Overlay saat hover -->
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-30 transition-all duration-300 flex items-center justify-center">
                            <i class="fas fa-search-plus text-white text-2xl opacity-0 group-hover:opacity-100 transition-opacity duration-300"></i>
                        </div>
                        
                        <!-- Admin controls -->
                        ${isAdmin ? `
                            <div class="absolute top-2 right-2 space-x-1">
                                <button onclick="editGaleri('${item.id}')" 
                                        class="bg-blue-600 text-white p-1 rounded hover:bg-blue-700">
                                    <i class="fas fa-edit text-xs"></i>
                                </button>
                                <button onclick="deleteGaleri('${item.id}')" 
                                        class="bg-red-600 text-white p-1 rounded hover:bg-red-700">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </div>
                        ` : ''}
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
                    </div>
                </div>
            `).join('');
        }

        // Search functionality
        document.getElementById('search-galeri').addEventListener('input', function() {
            currentSearch = this.value.toLowerCase();
            filterGaleri();
        });

        // Month filter
        document.getElementById('filter-bulan').addEventListener('change', function() {
            currentMonth = this.value;
            filterGaleri();
        });

        // Reset filter
        document.getElementById('reset-filter').addEventListener('click', function() {
            document.getElementById('search-galeri').value = '';
            document.getElementById('filter-bulan').value = '';
            currentSearch = '';
            currentMonth = '';
            filterGaleri();
        });

        function filterGaleri() {
            let filteredGaleri = allGaleri;
            
            // Filter by search
            if (currentSearch !== '') {
                filteredGaleri = filteredGaleri.filter(item => 
                    item.judul.toLowerCase().includes(currentSearch) ||
                    (item.deskripsi && item.deskripsi.toLowerCase().includes(currentSearch))
                );
            }
            
            // Filter by month
            if (currentMonth !== '') {
                filteredGaleri = filteredGaleri.filter(item => 
                    item.tanggal.startsWith(currentMonth)
                );
            }
            
            displayGaleri(filteredGaleri);
            
            // Show/hide no results message
            const noResults = document.getElementById('no-results');
            if (filteredGaleri.length === 0 && allGaleri.length > 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        // Modal controls
        const modal = document.getElementById('modal-galeri');
        const lightboxModal = document.getElementById('modal-lightbox');

        document.getElementById('btn-tambah-galeri').addEventListener('click', function() {
            openModal();
        });

        document.getElementById('close-modal').addEventListener('click', closeModal);
        document.getElementById('btn-batal').addEventListener('click', closeModal);
        document.getElementById('close-lightbox').addEventListener('click', closeLightbox);

        function openModal(isEdit = false, data = null) {
            const title = document.getElementById('modal-title');
            const form = document.getElementById('form-galeri');
            
            if (isEdit && data) {
                title.textContent = 'Edit Foto Galeri';
                document.getElementById('galeri-id').value = data.id;
                document.getElementById('galeri-judul').value = data.judul;
                document.getElementById('galeri-deskripsi').value = data.deskripsi || '';
                document.getElementById('galeri-tanggal').value = data.tanggal;
                
                // Show foto preview
                const preview = document.getElementById('foto-preview');
                const previewImg = document.getElementById('preview-image');
                preview.classList.remove('hidden');
                previewImg.src = `/uploads/galeri/${data.foto}`;
                
                // Make foto field optional for edit
                document.getElementById('galeri-foto').removeAttribute('required');
            } else {
                title.textContent = 'Tambah Foto Galeri';
                form.reset();
                document.getElementById('foto-preview').classList.add('hidden');
                document.getElementById('galeri-foto').setAttribute('required', 'required');
            }
            
            modal.classList.remove('hidden');
        }

        function closeModal() {
            modal.classList.add('hidden');
            document.getElementById('form-galeri').reset();
            document.getElementById('foto-preview').classList.add('hidden');
        }

        function openLightbox(id, foto, judul, deskripsi, tanggal) {
            document.getElementById('lightbox-image').src = `/uploads/galeri/${foto}`;
            document.getElementById('lightbox-title').textContent = judul;
            document.getElementById('lightbox-description').textContent = deskripsi;
            document.getElementById('lightbox-date').textContent = new Date(tanggal).toLocaleDateString('id-ID', { 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric' 
            });
            lightboxModal.classList.remove('hidden');
        }

        function closeLightbox() {
            lightboxModal.classList.add('hidden');
        }

        // Form submission
        document.getElementById('form-galeri').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const isEdit = formData.get('id') !== '';
            const url = isEdit ? `/api/admin/galeri/${formData.get('id')}` : '/api/admin/galeri';
            const method = isEdit ? 'PUT' : 'POST';
            
            try {
                const response = await fetch(url, {
                    method: method,
                    body: formData,
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('admin_token')}`
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert(isEdit ? 'Foto berhasil diperbarui!' : 'Foto berhasil ditambahkan!');
                    closeModal();
                    loadGaleri();
                } else {
                    alert(result.message || 'Terjadi kesalahan');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menyimpan data');
            }
        });

        // Edit galeri
        async function editGaleri(id) {
            try {
                const response = await fetch(`/api/admin/galeri/${id}`, {
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('admin_token')}`
                    }
                });
                const result = await response.json();
                
                if (result.success) {
                    openModal(true, result.data);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Gagal memuat data foto');
            }
        }

        // Delete galeri
        async function deleteGaleri(id) {
            if (!confirm('Apakah Anda yakin ingin menghapus foto ini?')) {
                return;
            }
            
            try {
                const response = await fetch(`/api/admin/galeri/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': `Bearer ${localStorage.getItem('admin_token')}`
                    }
                });
                
                const result = await response.json();
                
                if (result.success) {
                    alert('Foto berhasil dihapus!');
                    loadGaleri();
                } else {
                    alert(result.message || 'Gagal menghapus foto');
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Terjadi kesalahan saat menghapus foto');
            }
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            checkAdminStatus();
            loadGaleri();
        });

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
    </script>
</body>
</html>