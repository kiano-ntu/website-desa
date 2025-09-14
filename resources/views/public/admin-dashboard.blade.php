<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Website Desa</title>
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
                <a href="{{ route('admin.dashboard') }}" class="flex items-center px-4 py-3 text-white bg-blue-700">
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
                    <h1 class="text-2xl font-semibold text-gray-900">Dashboard</h1>
                    <div class="flex items-center space-x-4">
                        <span class="text-gray-600">Halo, <span id="admin-name">Admin</span></span>
                    </div>
                </div>
            </header>
            
            <!-- Page Content -->
            <main class="p-6">
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Total UMKM Card -->
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location.href='admin-umkm.html'">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-500 bg-opacity-75">
                                <i class="fas fa-store text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total UMKM</p>
                                <p id="total-umkm" class="text-2xl font-bold text-gray-900">-</p>
                                <p class="text-xs text-gray-500 mt-1">Klik untuk kelola</p>
                            </div>
                        </div>
                    </div>

                    <!-- Total Pengguna Card -->
                    <div class="bg-white rounded-lg shadow p-6 hover:shadow-lg transition-shadow cursor-pointer" onclick="window.location.href='admin-pengguna.html'">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-green-500 bg-opacity-75">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Admin</p>
                                <p id="total-pengguna" class="text-2xl font-bold text-gray-900">-</p>
                                <p class="text-xs text-gray-500 mt-1">Klik untuk kelola</p>
                            </div>
                        </div>
                    </div>

                    <!-- UMKM Bulan Ini -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-yellow-500 bg-opacity-75">
                                <i class="fas fa-calendar text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">UMKM Bulan Ini</p>
                                <p id="umkm-bulan-ini" class="text-2xl font-bold text-gray-900">-</p>
                                <p class="text-xs text-gray-500 mt-1">Pendaftaran baru</p>
                            </div>
                        </div>
                    </div>

                    <!-- Kategori UMKM -->
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-500 bg-opacity-75">
                                <i class="fas fa-tags text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Kategori UMKM</p>
                                <p id="total-kategori" class="text-2xl font-bold text-gray-900">-</p>
                                <p class="text-xs text-gray-500 mt-1">Jenis usaha</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="grid grid-cols-1 gap-6">
                    <!-- UMKM Terbaru -->
                    <div class="bg-white rounded-lg shadow">
                        <div class="p-6 border-b border-gray-200">
                            <div class="flex items-center justify-between">
                                <h3 class="text-lg font-medium text-gray-900">UMKM Terbaru</h3>
                                <a href="admin-umkm.html" class="text-sm text-blue-600 hover:text-blue-800 font-medium">Lihat Semua</a>
                            </div>
                        </div>
                        <div class="p-6">
                            <div id="recent-umkm">
                                <div class="text-center py-8">
                                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-600 mx-auto"></div>
                                    <p class="mt-4 text-gray-500">Memuat data UMKM...</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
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
        // Check authentication
        function checkAuth() {
            const token = localStorage.getItem('admin_token');
            if (!token) {
                window.location.href = '/admin/dashboard';
                return false;
            }
            return token;
        }

        // Show toast notification
        function showToast(message, type = 'info') {
            const toast = document.getElementById('toast');
            const icon = document.getElementById('toast-icon');
            const messageEl = document.getElementById('toast-message');
            
            // Set icon and color based on type
            if (type === 'success') {
                icon.innerHTML = '<i class="fas fa-check-circle text-green-500"></i>';
            } else if (type === 'error') {
                icon.innerHTML = '<i class="fas fa-exclamation-circle text-red-500"></i>';
            } else {
                icon.innerHTML = '<i class="fas fa-info-circle text-blue-500"></i>';
            }
            
            messageEl.textContent = message;
            
            // Show toast
            toast.classList.remove('translate-x-full');
            toast.classList.add('translate-x-0');
            
            // Auto hide after 3 seconds
            setTimeout(() => {
                hideToast();
            }, 3000);
        }

        function hideToast() {
            const toast = document.getElementById('toast');
            toast.classList.remove('translate-x-0');
            toast.classList.add('translate-x-full');
        }

        // Load dashboard data
        async function loadDashboardData() {
            const token = checkAuth();
            if (!token) return;

            try {
                // Load dashboard stats
                const response = await fetch('/api/admin/dashboard', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    document.getElementById('total-umkm').textContent = data.data.total_umkm;
                    document.getElementById('admin-name').textContent = data.data.pengguna.name;
                    
                    // Load total pengguna
                    loadTotalPengguna(token);
                    // Load recent UMKM
                    loadRecentUmkm(token);
                    // Load UMKM statistics
                    loadUmkmStats(token);
                } else {
                    showToast('Gagal memuat data dashboard', 'error');
                }
            } catch (error) {
                console.error('Error loading dashboard:', error);
                showToast('Terjadi kesalahan saat memuat data', 'error');
            }
        }

        // Load UMKM statistics
        async function loadUmkmStats(token) {
            try {
                const response = await fetch('/api/admin/umkm', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    const umkmList = data.data;
                    
                    // Calculate UMKM this month
                    const thisMonth = new Date().getMonth();
                    const thisYear = new Date().getFullYear();
                    const thisMonthUmkm = umkmList.filter(umkm => {
                        const createdDate = new Date(umkm.created_at);
                        return createdDate.getMonth() === thisMonth && createdDate.getFullYear() === thisYear;
                    });
                    document.getElementById('umkm-bulan-ini').textContent = thisMonthUmkm.length;
                    
                    // Calculate categories
                    const categories = [...new Set(umkmList.map(umkm => umkm.kategori))];
                    document.getElementById('total-kategori').textContent = categories.length;
                    
                    // Display category statistics
                    displayKategoriStats(umkmList);
                }
            } catch (error) {
                console.error('Error loading UMKM stats:', error);
            }
        }

        // Display category statistics
        function displayKategoriStats(umkmList) {
            const container = document.getElementById('kategori-stats');
            
            if (umkmList.length === 0) {
                container.innerHTML = '<p class="text-gray-500 text-center py-4">Belum ada data UMKM</p>';
                return;
            }

            // Count by category
            const categoryCount = {};
            umkmList.forEach(umkm => {
                categoryCount[umkm.kategori] = (categoryCount[umkm.kategori] || 0) + 1;
            });

            // Sort by count
            const sortedCategories = Object.entries(categoryCount)
                .sort(([,a], [,b]) => b - a)
                .slice(0, 5); // Top 5 categories

            container.innerHTML = `
                <div class="space-y-3">
                    ${sortedCategories.map(([kategori, count]) => `
                        <div class="flex items-center justify-between">
                            <span class="text-sm font-medium text-gray-900 capitalize">${kategori}</span>
                            <div class="flex items-center">
                                <div class="w-16 bg-gray-200 rounded-full h-2 mr-3">
                                    <div class="bg-blue-600 h-2 rounded-full" style="width: ${(count / umkmList.length) * 100}%"></div>
                                </div>
                                <span class="text-sm font-semibold text-gray-600">${count}</span>
                            </div>
                        </div>
                    `).join('')}
                </div>
            `;
        }

        // Load total pengguna
        async function loadTotalPengguna(token) {
            try {
                const response = await fetch('/api/admin/pengguna', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                if (data.success) {
                    document.getElementById('total-pengguna').textContent = data.data.length;
                }
            } catch (error) {
                console.error('Error loading pengguna count:', error);
            }
        }

                // Load recent UMKM
                async function loadRecentUmkm(token) {
            try {
                const response = await fetch('/api/admin/umkm', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    const recentUmkm = data.data.slice(0, 6); // Get latest 6 for grid
                    displayRecentUmkm(recentUmkm);
                } else {
                    document.getElementById('recent-umkm').innerHTML = '<div class="text-center py-8"><p class="text-gray-500">Gagal memuat data UMKM</p></div>';
                }
            } catch (error) {
                console.error('Error loading recent UMKM:', error);
                document.getElementById('recent-umkm').innerHTML = '<div class="text-center py-8"><p class="text-gray-500">Gagal memuat data UMKM</p></div>';
            }
        }

        function displayRecentUmkm(umkmList) {
            const container = document.getElementById('recent-umkm');
            
            if (umkmList.length === 0) {
                container.innerHTML = `
                    <div class="text-center py-12">
                        <i class="fas fa-store text-gray-300 text-6xl mb-4"></i>
                        <h3 class="text-lg font-medium text-gray-900 mb-2">Belum ada UMKM yang terdaftar</h3>
                    </div>
                `;
                return;
            }

            container.innerHTML = `
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    ${umkmList.map(umkm => `
                        <div class="bg-gray-50 rounded-lg p-4 hover:bg-gray-100 transition-colors">
                            <div class="aspect-w-16 aspect-h-12 mb-4">
                                ${umkm.foto ? 
                                    `<img src="/uploads/umkm/${umkm.foto}" 
                                          alt="${umkm.nama_usaha}" 
                                          class="w-full h-48 object-cover rounded-lg shadow-sm">` : 
                                    `<div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                                        <div class="text-center">
                                            <i class="fas fa-store text-gray-400 text-4xl mb-2"></i>
                                            <p class="text-gray-500 text-sm">Tidak ada foto</p>
                                        </div>
                                    </div>`
                                }
                            </div>
                            <div class="space-y-2">
                                <h4 class="font-semibold text-gray-900 text-lg">${umkm.nama_usaha}</h4>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-user mr-1"></i>${umkm.pemilik}
                                </p>
                                <p class="text-sm text-gray-600">
                                    <i class="fas fa-tag mr-1"></i>${umkm.kategori.charAt(0).toUpperCase() + umkm.kategori.slice(1)}
                                </p>
                                ${umkm.telepon ? `
                                    <p class="text-sm text-gray-600">
                                        <i class="fas fa-phone mr-1"></i>${umkm.telepon}
                                    </p>
                                ` : ''}
                                ${umkm.deskripsi ? `
                                    <p class="text-sm text-gray-500 mt-2">${umkm.deskripsi.length > 80 ? umkm.deskripsi.substring(0, 80) + '...' : umkm.deskripsi}</p>
                                ` : ''}
                                <div class="flex items-center justify-between pt-3 border-t border-gray-200">
                                    <span class="text-xs text-gray-400">
                                        <i class="fas fa-calendar mr-1"></i>
                                        ${new Date(umkm.created_at).toLocaleDateString('id-ID')}
                                    </span>
                                    <a href="{{ route('admin.umkm') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                        Kelola →
                                    </a>
                                </div>
                            </div>
                        </div>
                    `).join('')}
                </div>
                
                ${umkmList.length >= 3 ? `
                    <div class="text-center mt-6 pt-6 border-t border-gray-200">
                        <a href="admin-umkm.html" class="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            <i class="fas fa-list mr-2"></i>
                            Lihat Semua UMKM (${umkmList.length} total)
                        </a>
                    </div>
                ` : ''}
            `;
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
        document.getElementById('logout-btn').addEventListener('click', logout);
        document.getElementById('toast-close').addEventListener('click', hideToast);

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', function() {
            loadDashboardData();
        });
    </script>
</body>
</html>