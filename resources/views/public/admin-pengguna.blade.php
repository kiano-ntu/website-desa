<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - Admin Dashboard</title>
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

                <a href="{{ route('admin.galeri') }}" class="flex items-center px-4 py-3 text-white hover:bg-blue-700">
                    <i class="fas fa-images mr-3"></i>
                    Kelola Galeri
                </a>

                <a href="{{ route('admin.pengguna') }}" class="flex items-center px-4 py-3 text-white bg-blue-700">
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
                    <h1 class="text-2xl font-semibold text-gray-900">Kelola Pengguna</h1>
                    <div class="flex items-center space-x-4">
                        <button id="add-pengguna-btn" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                            <i class="fas fa-user-plus mr-2"></i>Tambah Admin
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
                            <div class="p-3 rounded-full bg-green-500 bg-opacity-75">
                                <i class="fas fa-users text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Admin</p>
                                <p id="total-pengguna" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-blue-500 bg-opacity-75">
                                <i class="fas fa-user-check text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Admin Aktif</p>
                                <p id="admin-aktif" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-3 rounded-full bg-purple-500 bg-opacity-75">
                                <i class="fas fa-calendar-plus text-white text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Bergabung Bulan Ini</p>
                                <p id="pengguna-bulan-ini" class="text-2xl font-bold text-gray-900">-</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Search -->
                <div class="bg-white rounded-lg shadow mb-6">
                    <div class="p-6">
                        <div class="flex flex-col md:flex-row gap-4">
                            <div class="flex-1">
                                <input type="text" 
                                       id="search-input" 
                                       placeholder="Cari pengguna..." 
                                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Pengguna Table -->
                <div class="bg-white rounded-lg shadow">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Daftar Pengguna Admin</h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Bergabung</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="pengguna-table-body" class="bg-white divide-y divide-gray-200">
                                <!-- Loading state -->
                                <tr>
                                    <td colspan="6" class="px-6 py-8 text-center">
                                        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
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

    <!-- Add Pengguna Modal -->
    <div id="add-pengguna-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Tambah Admin Baru</h3>
                    <button id="close-add-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <form id="pengguna-form" class="mt-6 space-y-4">
                    <!-- Nama -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="name" 
                               name="name" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: John Doe">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="email" 
                               name="email" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="contoh@email.com">
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   required
                                   minlength="6"
                                   class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                                   placeholder="Minimal 6 karakter">
                            <button type="button" 
                                    id="toggle-password"
                                    class="absolute inset-y-0 right-0 pr-3 flex items-center">
                                <i class="fas fa-eye text-gray-400 hover:text-gray-600"></i>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Konfirmasi Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">
                            Konfirmasi Password <span class="text-red-500">*</span>
                        </label>
                        <input type="password" 
                               id="password_confirmation" 
                               name="password_confirmation" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Ulangi password">
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                id="cancel-add-pengguna"
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            Batal
                        </button>
                        <button type="submit" 
                                id="submit-pengguna-btn"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="submit-text">Simpan</span>
                            <i id="submit-spinner" class="fas fa-spinner fa-spin ml-2 hidden"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Pengguna Modal -->
    <div id="edit-pengguna-modal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
        <div class="relative top-20 mx-auto p-5 border w-full max-w-md shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <!-- Modal Header -->
                <div class="flex items-center justify-between pb-4 border-b border-gray-200">
                    <h3 class="text-lg font-medium text-gray-900">Edit Admin</h3>
                    <button id="close-edit-modal" class="text-gray-400 hover:text-gray-600">
                        <i class="fas fa-times text-xl"></i>
                    </button>
                </div>
                
                <!-- Modal Body -->
                <form id="edit-pengguna-form" class="mt-6 space-y-4">
                    <input type="hidden" id="edit-pengguna-id">
                    
                    <!-- Nama -->
                    <div>
                        <label for="edit-name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Lengkap <span class="text-red-500">*</span>
                        </label>
                        <input type="text" 
                               id="edit-name" 
                               name="name" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Email -->
                    <div>
                        <label for="edit-email" class="block text-sm font-medium text-gray-700 mb-2">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input type="email" 
                               id="edit-email" 
                               name="email" 
                               required
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    
                    <!-- Password -->
                    <div>
                        <label for="edit-password" class="block text-sm font-medium text-gray-700 mb-2">
                            Password Baru
                        </label>
                        <input type="password" 
                               id="edit-password" 
                               name="password" 
                               minlength="6"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Kosongkan jika tidak ingin mengubah">
                        <p class="text-xs text-gray-500 mt-1">Kosongkan jika tidak ingin mengubah password</p>
                    </div>
                    
                    <!-- Form Actions -->
                    <div class="flex items-center justify-end space-x-4 pt-6 border-t border-gray-200">
                        <button type="button" 
                                id="cancel-edit-pengguna"
                                class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="submit" 
                                id="submit-edit-btn"
                                class="px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 disabled:opacity-50 disabled:cursor-not-allowed">
                            <span id="edit-submit-text">Update</span>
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
                <h3 class="text-lg font-medium text-gray-900 mt-4">Hapus Admin</h3>
                <div class="mt-2 px-7 py-3">
                    <p class="text-sm text-gray-500">
                        Apakah Anda yakin ingin menghapus admin "<span id="delete-pengguna-name"></span>"? 
                        Tindakan ini tidak dapat dibatalkan.
                    </p>
                </div>
                <div class="items-center px-4 py-3">
                    <button id="confirm-delete" class="px-4 py-2 bg-red-500 text-white text-base font-medium rounded-md w-24 mr-2 hover:bg-red-600">
                        Hapus
                    </button>
                    <button id="cancel-delete" class="px-4 py-2 bg-gray-300 text-gray-900 text-base font-medium rounded-md w-24 hover:bg-gray-400">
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
        let allPengguna = [];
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

        // Load Pengguna data
        async function loadPengguna() {
            const token = checkAuth();
            if (!token) return;

            try {
                const response = await fetch('/api/admin/pengguna', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    allPengguna = data.data;
                    displayPengguna(allPengguna);
                    updateStats();
                } else {
                    showToast('Gagal memuat data pengguna', 'error');
                }
            } catch (error) {
                console.error('Error loading pengguna:', error);
                showToast('Terjadi kesalahan saat memuat data', 'error');
            }
        }

        // Display Pengguna in table
        function displayPengguna(penggunaList) {
            const tbody = document.getElementById('pengguna-table-body');
            
            if (penggunaList.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="6" class="px-6 py-8 text-center">
                            <i class="fas fa-users text-gray-300 text-4xl mb-4"></i>
                            <p class="text-gray-500">Belum ada pengguna admin</p>
                        </td>
                    </tr>
                `;
                return;
            }

            const currentUserId = JSON.parse(localStorage.getItem('admin_user') || '{}').id;

            tbody.innerHTML = penggunaList.map(pengguna => `
                <tr class="hover:bg-gray-50">
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                            ${pengguna.id}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="flex items-center">
                            <div class="h-10 w-10 rounded-full bg-blue-500 flex items-center justify-center mr-3">
                                <span class="text-white font-medium">${pengguna.name.charAt(0).toUpperCase()}</span>
                            </div>
                            <div>
                                <div class="text-sm font-medium text-gray-900">${pengguna.name}</div>
                                ${pengguna.id === currentUserId ? '<span class="text-xs text-blue-600">(Anda)</span>' : ''}
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm text-gray-900">${pengguna.email}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            ${pengguna.role}
                        </span>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        ${new Date(pengguna.created_at).toLocaleDateString('id-ID')}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <div class="flex space-x-2">
                            <button onclick="openEditModal('${pengguna.id}')" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-edit"></i>
                            </button>
                            ${pengguna.id !== currentUserId ? `
                                <button onclick="openDeleteModal('${pengguna.id}', '${pengguna.name}')" class="text-red-600 hover:text-red-900">
                                    <i class="fas fa-trash"></i>
                                </button>
                            ` : ''}
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // Update statistics
        function updateStats() {
            document.getElementById('total-pengguna').textContent = allPengguna.length;
            document.getElementById('admin-aktif').textContent = allPengguna.length; // All admin are active
            
            const thisMonth = new Date().getMonth();
            const thisYear = new Date().getFullYear();
            const thisMonthPengguna = allPengguna.filter(pengguna => {
                const createdDate = new Date(pengguna.created_at);
                return createdDate.getMonth() === thisMonth && createdDate.getFullYear() === thisYear;
            });
            document.getElementById('pengguna-bulan-ini').textContent = thisMonthPengguna.length;
        }

        // Search function
        function filterPengguna() {
            const searchTerm = document.getElementById('search-input').value.toLowerCase();
            
            let filteredPengguna = allPengguna;
            
            if (searchTerm) {
                filteredPengguna = filteredPengguna.filter(pengguna => 
                    pengguna.name.toLowerCase().includes(searchTerm) ||
                    pengguna.email.toLowerCase().includes(searchTerm) ||
                    pengguna.id.toLowerCase().includes(searchTerm)
                );
            }
            
            displayPengguna(filteredPengguna);
        }

        // Add pengguna modal functions
        function openAddModal() {
            document.getElementById('add-pengguna-modal').classList.remove('hidden');
            document.getElementById('pengguna-form').reset();
        }

        function closeAddModal() {
            document.getElementById('add-pengguna-modal').classList.add('hidden');
        }

        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById('password');
            const icon = document.querySelector('#toggle-password i');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.className = 'fas fa-eye-slash text-gray-400 hover:text-gray-600';
            } else {
                passwordInput.type = 'password';
                icon.className = 'fas fa-eye text-gray-400 hover:text-gray-600';
            }
        }

        // Submit pengguna form
        async function submitPenggunaForm(e) {
            e.preventDefault();
            
            const token = checkAuth();
            if (!token) return;

            const password = document.getElementById('password').value;
            const passwordConfirmation = document.getElementById('password_confirmation').value;

            if (password !== passwordConfirmation) {
                showToast('Password dan konfirmasi password tidak sama', 'error');
                return;
            }

            const submitBtn = document.getElementById('submit-pengguna-btn');
            const submitText = document.getElementById('submit-text');
            const submitSpinner = document.getElementById('submit-spinner');

            // Show loading state
            submitBtn.disabled = true;
            submitText.textContent = 'Menyimpan...';
            submitSpinner.classList.remove('hidden');

            try {
                const formData = {
                    name: document.getElementById('name').value,
                    email: document.getElementById('email').value,
                    password: password
                };

                const response = await fetch('/api/admin/pengguna', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    showToast('Admin berhasil ditambahkan!', 'success');
                    closeAddModal();
                    loadPengguna(); // Reload data
                } else {
                    showToast(data.message || 'Gagal menambahkan admin', 'error');
                }
            } catch (error) {
                console.error('Error adding pengguna:', error);
                showToast('Terjadi kesalahan saat menyimpan', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitText.textContent = 'Simpan';
                submitSpinner.classList.add('hidden');
            }
        }

        // Edit modal functions
        function openEditModal(id) {
            const pengguna = allPengguna.find(p => p.id === id);
            if (!pengguna) return;

            currentEditId = id;
            document.getElementById('edit-pengguna-id').value = id;
            document.getElementById('edit-name').value = pengguna.name;
            document.getElementById('edit-email').value = pengguna.email;
            document.getElementById('edit-password').value = '';
            
            document.getElementById('edit-pengguna-modal').classList.remove('hidden');
        }

        function closeEditModal() {
            document.getElementById('edit-pengguna-modal').classList.add('hidden');
            currentEditId = null;
        }

        // Submit edit form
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
                const formData = {
                    name: document.getElementById('edit-name').value,
                    email: document.getElementById('edit-email').value
                };

                const password = document.getElementById('edit-password').value;
                if (password) {
                    formData.password = password;
                }

                const response = await fetch(`/api/admin/pengguna/${currentEditId}`, {
                    method: 'PUT',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(formData)
                });

                const data = await response.json();

                if (data.success) {
                    showToast('Admin berhasil diupdate!', 'success');
                    closeEditModal();
                    loadPengguna(); // Reload data
                } else {
                    showToast(data.message || 'Gagal mengupdate admin', 'error');
                }
            } catch (error) {
                console.error('Error updating pengguna:', error);
                showToast('Terjadi kesalahan saat mengupdate', 'error');
            } finally {
                // Reset button state
                submitBtn.disabled = false;
                submitText.textContent = 'Update';
                submitSpinner.classList.add('hidden');
            }
        }

        // Delete modal functions
        function openDeleteModal(id, name) {
            currentDeleteId = id;
            document.getElementById('delete-pengguna-name').textContent = name;
            document.getElementById('delete-modal').classList.remove('hidden');
        }

        function closeDeleteModal() {
            document.getElementById('delete-modal').classList.add('hidden');
            currentDeleteId = null;
        }

        // Delete pengguna
        async function deletePengguna() {
            if (!currentDeleteId) return;
            
            const token = checkAuth();
            if (!token) return;

            try {
                const response = await fetch(`/api/admin/pengguna/${currentDeleteId}`, {
                    method: 'DELETE',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();
                
                if (data.success) {
                    showToast('Admin berhasil dihapus', 'success');
                    closeDeleteModal();
                    loadPengguna(); // Reload data
                } else {
                    showToast(data.message || 'Gagal menghapus admin', 'error');
                }
            } catch (error) {
                console.error('Error deleting pengguna:', error);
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
        document.getElementById('add-pengguna-btn').addEventListener('click', openAddModal);
        document.getElementById('close-add-modal').addEventListener('click', closeAddModal);
        document.getElementById('cancel-add-pengguna').addEventListener('click', closeAddModal);
        document.getElementById('pengguna-form').addEventListener('submit', submitPenggunaForm);
        document.getElementById('toggle-password').addEventListener('click', togglePassword);
        
        document.getElementById('close-edit-modal').addEventListener('click', closeEditModal);
        document.getElementById('cancel-edit-pengguna').addEventListener('click', closeEditModal);
        document.getElementById('edit-pengguna-form').addEventListener('submit', submitEditForm);
        
        document.getElementById('search-input').addEventListener('input', filterPengguna);
        document.getElementById('confirm-delete').addEventListener('click', deletePengguna);
        document.getElementById('cancel-delete').addEventListener('click', closeDeleteModal);
        document.getElementById('logout-btn').addEventListener('click', logout);
        document.getElementById('toast-close').addEventListener('click', () => {
            document.getElementById('toast').classList.add('translate-x-full');
        });

        // Load admin name
        const adminUser = JSON.parse(localStorage.getItem('admin_user') || '{}');
        if (adminUser.name) {
            document.getElementById('admin-name').textContent = adminUser.name;
        }

        // Load data when page loads
        document.addEventListener('DOMContentLoaded', loadPengguna);
    </script>
</body>
</html>