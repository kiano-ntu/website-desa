<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Produk Unggulan - Website Desa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-white">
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
                    <a href="{{ route('profil.produk') }}" class="text-blue-600 font-medium">Produk</a>
                    <a href="{{ route('profil.galeri') }}" class="text-gray-700 hover:text-blue-600 font-medium">Galeri</a>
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

    <!-- Header Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Produk Unggulan Desa
                </h1>
                <p class="text-xl text-blue-100">
                    Kualitas terbaik dari tangan kreatif masyarakat desa
                </p>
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
                               id="search-produk" 
                               placeholder="Cari Produk Unggulan..." 
                               class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <i class="fas fa-search absolute left-3 top-3 text-gray-400"></i>
                    </div>
                </div>
                
                <!-- Category Filter -->
                <div id="category-filters" class="flex gap-2 flex-wrap">
                    <button class="filter-btn active bg-blue-600 text-white px-4 py-2 rounded-lg font-medium" data-kategori="all">
                        Semua
                    </button>
                    <!-- Category buttons akan diisi dari API -->
                </div>
            </div>
        </div>
    </section>

    <!-- Produk Grid -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <div id="produk-grid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- Loading state -->
                <div class="col-span-full text-center py-16">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                    <p class="mt-4 text-gray-500">Memuat data produk unggulan...</p>
                </div>
            </div>
            
            <!-- No Results Message -->
            <div id="no-results" class="hidden text-center py-16">
                <i class="fas fa-search text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-semibold text-gray-500 mb-2">Tidak ada produk unggulan ditemukan</h3>
                <p class="text-gray-400">Coba gunakan kata kunci atau filter yang berbeda</p>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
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
        let allProduk = [];
        let currentFilter = 'all';
        let currentSearch = '';

        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });

        // Load Produk data from API
        async function loadProduk() {
            try {
                const response = await fetch('/api/public/produk-unggulan');
                const data = await response.json();
                
                if (data.success) {
                    allProduk = data.data;
                    displayProduk(allProduk);
                    loadKategori();
                }
            } catch (error) {
                console.error('Error loading Produk:', error);
                document.getElementById('produk-grid').innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-exclamation-triangle text-red-500 text-4xl mb-4"></i>
                        <p class="text-gray-500">Gagal memuat data produk unggulan</p>
                    </div>
                `;
            }
        }

        // Load categories for filter
        async function loadKategori() {
            try {
                const response = await fetch('/api/public/produk-unggulan/kategori');
                const data = await response.json();
                
                if (data.success) {
                    const filterContainer = document.getElementById('category-filters');
                    const existingAllButton = filterContainer.querySelector('[data-kategori="all"]');
                    
                    data.data.forEach(kategori => {
                        const button = document.createElement('button');
                        button.className = 'filter-btn bg-gray-200 text-gray-700 px-4 py-2 rounded-lg font-medium hover:bg-gray-300';
                        button.setAttribute('data-kategori', kategori);
                        button.textContent = kategori.charAt(0).toUpperCase() + kategori.slice(1);
                        
                        button.addEventListener('click', function() {
                            setActiveFilter(this);
                            currentFilter = kategori;
                            filterProduk();
                        });
                        
                        filterContainer.appendChild(button);
                    });
                }
            } catch (error) {
                console.error('Error loading categories:', error);
            }
        }

        function displayProduk(produkList) {
            const grid = document.getElementById('produk-grid');
            
            if (produkList.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-12">
                        <i class="fas fa-star text-gray-300 text-6xl mb-4"></i>
                        <p class="text-gray-500 text-lg">Belum ada produk unggulan yang terdaftar</p>
                    </div>
                `;
                return;
            }

            grid.innerHTML = produkList.map(produk => `
                <div class="produk-card bg-white rounded-lg shadow-lg overflow-hidden hover:shadow-xl transition" 
                     data-kategori="${produk.kategori}" 
                     data-nama="${produk.nama_produk.toLowerCase()}">
                    
                    ${produk.foto ? 
                        `<img src="/uploads/produk/${produk.foto}" alt="${produk.nama_produk}" class="w-full h-48 object-cover">` : 
                        `<div class="w-full h-48 bg-gray-200 flex items-center justify-center">
                            <i class="fas fa-star text-gray-400 text-4xl"></i>
                        </div>`
                    }
                    
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <span class="bg-blue-100 text-blue-800 text-xs px-3 py-1 rounded-full font-medium">
                                ${produk.kategori.charAt(0).toUpperCase() + produk.kategori.slice(1)}
                            </span>
                            <span class="text-xs text-gray-500">
                                ${new Date(produk.created_at).toLocaleDateString('id-ID')}
                            </span>
                        </div>
                        
                        <h3 class="text-xl font-bold text-gray-900 mb-2">${produk.nama_produk}</h3>
                        
                        <div class="space-y-2 mb-4">
                            ${produk.nomor_kontak ? `
                                <p class="text-gray-600 text-sm">
                                    <i class="fas fa-phone mr-2 text-gray-400"></i>${produk.nomor_kontak}
                                </p>
                            ` : ''}
                        </div>
                        
                        ${produk.deskripsi ? `
                            <p class="text-gray-500 text-sm mb-4">${produk.deskripsi.length > 100 ? produk.deskripsi.substring(0, 100) + '...' : produk.deskripsi}</p>
                        ` : ''}
                        
                        <div class="flex items-center justify-between">
                            ${produk.nomor_kontak ? `
                                <a href="tel:${produk.nomor_kontak}" 
                                   class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                                    <i class="fas fa-phone mr-2"></i>Hubungi
                                </a>
                            ` : ''}
                            ${produk.nomor_kontak ? `
                                <a href="https://wa.me/62${produk.nomor_kontak.replace(/^0/, '')}" 
                                   target="_blank"
                                   class="bg-green-500 text-white px-4 py-2 rounded-lg hover:bg-green-600 transition">
                                    <i class="fab fa-whatsapp mr-2"></i>WhatsApp
                                </a>
                            ` : ''}
                        </div>
                    </div>
                </div>
            `).join('');
        }

        // Search functionality
        document.getElementById('search-produk').addEventListener('input', function() {
            currentSearch = this.value.toLowerCase();
            filterProduk();
        });

        // Set active filter
        function setActiveFilter(activeButton) {
            document.querySelectorAll('.filter-btn').forEach(btn => {
                btn.classList.remove('active', 'bg-blue-600', 'text-white');
                btn.classList.add('bg-gray-200', 'text-gray-700');
            });
            
            activeButton.classList.remove('bg-gray-200', 'text-gray-700');
            activeButton.classList.add('active', 'bg-blue-600', 'text-white');
        }

        // All filter button event
        document.querySelector('[data-kategori="all"]').addEventListener('click', function() {
            setActiveFilter(this);
            currentFilter = 'all';
            filterProduk();
        });

        function filterProduk() {
            let filteredProduk = allProduk;
            
            // Filter by category
            if (currentFilter !== 'all') {
                filteredProduk = filteredProduk.filter(produk => produk.kategori === currentFilter);
            }
            
            // Filter by search
            if (currentSearch !== '') {
                filteredProduk = filteredProduk.filter(produk => 
                    produk.nama_produk.toLowerCase().includes(currentSearch)
                );
            }
            
            displayProduk(filteredProduk);
            
            // Show/hide no results message
            const noResults = document.getElementById('no-results');
            if (filteredProduk.length === 0 && allProduk.length > 0) {
                noResults.classList.remove('hidden');
            } else {
                noResults.classList.add('hidden');
            }
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', loadProduk);
    </script>
</body>
</html>