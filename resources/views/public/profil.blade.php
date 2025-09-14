<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Desa - Padukuhan Suru, Gunung Kidul</title>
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
                    <a href="{{ route('profil.desa') }}" class="text-blue-600 font-medium">Profil Desa</a>
                    <a href="{{ route('profil.umkm') }}" class="text-gray-700 hover:text-blue-600 font-medium">UMKM</a>
                    <a href="{{ route('profil.produk') }}" class="text-gray-700 hover:text-blue-600 font-medium">Produk</a>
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
                    <a href= "{{ route('admin.login') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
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

    <!-- Hero Section -->
    <section class="bg-gradient-to-r from-blue-600 to-blue-800 text-white py-16">
        <div class="container mx-auto px-4">
            <div class="text-center">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">
                    Profil Padukuhan Suru
                </h1>
                <p class="text-xl text-blue-100 mb-6">
                    Desa Kemadang, Kapanewon Tanjung sari, Kabupaten Gunung Kidul
                </p>
                <p class="text-lg text-blue-200">
                    Daerah Istimewa Yogyakarta
                </p>
            </div>
        </div>
    </section>

    <!-- Informasi Umum -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Info Geografis -->
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 mb-6">Informasi Geografis</h2>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-map-marker-alt text-red-500 mt-1 mr-3"></i>
                            <div>
                                <strong>Lokasi:</strong><br>
                                <span class="text-gray-600">Padukuhan Suru, Desa Kemadang<br>
                                Kapanewon Tanjung sari, Kabupaten Gunung Kidul<br>
                                Daerah Istimewa Yogyakarta</span>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-mountain text-green-500 mt-1 mr-3"></i>
                            <div>
                                <strong>Topografi:</strong><br>
                                <span class="text-gray-600">Daerah perbukitan dengan topografi karst (pegunungan kapur), terletak di dataran tinggi Gunung Kidul</span>
                            </div>
                        </div>
                        
                        <div class="flex items-start">
                            <i class="fas fa-road text-blue-500 mt-1 mr-3"></i>
                            <div>
                                <strong>Akses:</strong><br>
                                <span class="text-gray-600">Jarak sekitar 18 km dari Wonosari </span>
                            </div>
                        </div>

                        
                    </div>
                </div>
                
                <!-- Foto Desa -->
                <div class="bg-gray-100 rounded-lg p-8">
                    <div class="bg-gradient-to-br from-green-400 to-green-600 rounded-lg h-64 flex items-center justify-center text-white overflow-hidden">
                        <img src="/storage/gambar/suru.png" alt="Pemandangan Bukit Suru" class="w-full h-full object-cover rounded-lg">
                    </div>
                    <div class="text-center mt-4">
                        <p class="text-lg font-semibold text-gray-800">Pemandangan Bukit Suru</p>
                        <p class="text-sm text-gray-600">Gunung Kidul, Yogyakarta</p>
                        <p class="text-sm text-gray-600 mt-2">
                            Padukuhan Suru terletak di daerah perbukitan dengan pemandangan alam yang indah dan udara yang sejuk
                        </p>
                    </div>
            </div>
        </div>
    </section>

    <!-- Sejarah dan Karakteristik -->
    <section class="py-16 bg-gray-50">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Sejarah dan Karakteristik</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Sejarah -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-history text-blue-600 text-2xl mr-4"></i>
                        <h3 class="text-xl font-bold text-gray-900">Sejarah Wilayah</h3>
                    </div>
                    <div class="space-y-4 text-gray-600">
                        <p>
                            Pada masa awal Kerajaan Majapahit, seorang abdi keraton bernama Prabu Wijaya atau Eyang Sekawit mengembara ke Gunungkidul. Ia mendirikan dusun baru bernama Kemadang setelah upacara “Pati Obong”. Nama tersebut dipilih karena situasi desa dianggap sudah mapan dan tentram setelah masa pengembaraan
                        </p>
                        <p>
                           Padukuhan Suru adalah salah satu dari 17 padukuhan di Desa Kemadang, Kecamatan Tanjungsari, Gunungkidul
                        </p>
                        <p>
                            Menurut data 2023, Suru memiliki 4 RT, kurang lebih 120 keluarga, dan total penduduk sekitar 333 jiwa .
                        </p>
                    </div>
                </div>

                <!-- Karakteristik Wilayah -->
                <div class="bg-white rounded-lg shadow-lg p-8">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-landscape text-green-600 text-2xl mr-4"></i>
                        <h3 class="text-xl font-bold text-gray-900">Karakteristik Wilayah</h3>
                    </div>
                    <div class="space-y-4 text-gray-600">
                        <p>
                            Padukuhan Suru terletak di daerah perbukitan dengan topografi karst yang didominasi oleh batu gamping. Kondisi ini memberikan tantangan sekaligus keunikan tersendiri.
                        </p>
                        <p>
                            Wilayah ini menghadapi tantangan akses jalan yang cukup terjal, namun menawarkan pemandangan alam yang indah dan udara pegunungan yang sejuk.
                        </p>
                        <p>
                            Masyarakat di daerah ini umumnya bermata pencaharian sebagai pedagang di Pantai Kukup.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Statistik Wilayah -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Data Wilayah</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div class="text-center p-6">
                    <div class="bg-blue-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-map text-blue-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-blue-600 mb-2">1</h3>
                    <p class="text-gray-600">dari 17 Padukuhan di Kalurahan Kampung</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="bg-green-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-route text-green-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-green-600 mb-2">18 KM</h3>
                    <p class="text-gray-600">Jarak dari Wonosari</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="bg-purple-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-mountain text-purple-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-purple-600 mb-2">Karst</h3>
                    <p class="text-gray-600">Topografi Pegunungan Kapur</p>
                </div>
                
                <div class="text-center p-6">
                    <div class="bg-orange-100 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-seedling text-orange-600 text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold text-orange-600 mb-2">Pedagang</h3>
                    <p class="text-gray-600">Mata Pencaharian Utama</p>
                </div>
            </div>
        </div>
    </section>


    <!-- Potensi dan Tantangan -->
    <section class="py-16 bg-white">
        <div class="container mx-auto px-4">
            <h2 class="text-3xl font-bold text-gray-900 text-center mb-12">Potensi dan Tantangan</h2>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Potensi -->
                <div class="bg-green-50 rounded-lg p-8">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-star text-green-600 text-2xl mr-4"></i>
                        <h3 class="text-2xl font-bold text-green-700">Potensi Daerah</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Pemandangan alam perbukitan yang indah dan udara sejuk</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Potensi wisata alam dan ekowisata pegunungan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Lahan pertanian di daerah perbukitan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Sumber daya alam batu kapur dan bahan galian</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Kearifan lokal dan budaya Jawa yang masih terjaga</span>
                        </li>
                    </ul>
                </div>
                
                <!-- Tantangan -->
                <div class="bg-orange-50 rounded-lg p-8">
                    <div class="flex items-center mb-6">
                        <i class="fas fa-exclamation-triangle text-orange-600 text-2xl mr-4"></i>
                        <h3 class="text-2xl font-bold text-orange-700">Tantangan</h3>
                    </div>
                    <ul class="space-y-4">
                        <li class="flex items-start">
                            <i class="fas fa-road text-orange-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Akses jalan yang menantang karena topografi berbukit</span>
                        </li>

                        <li class="flex items-start">
                            <i class="fas fa-signal text-orange-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Keterbatasan sinyal komunikasi di daerah perbukitan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-dollar-sign text-orange-500 mt-1 mr-3"></i>
                            <span class="text-gray-700">Keterbatasan ekonomi masyarakat</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Visi Misi -->
    <section class="py-16 bg-blue-600 text-white">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold mb-4">Visi dan Misi</h2>
                <p class="text-xl text-blue-100">Menuju Padukuhan Suru yang Maju, Mandiri, dan Sejahtera</p>
            </div>
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
                <!-- Visi -->
                <div class="text-center">
                    <div class="bg-blue-500 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
                        <i class="fas fa-eye text-white text-2xl"></i>
                    </div>
                    <h3 class="text-2xl font-bold mb-6">VISI</h3>
                    <p class="text-lg text-blue-100 leading-relaxed">
                        "Mewujudkan Padukuhan Suru sebagai daerah yang maju, mandiri, dan sejahtera dengan 
                        memanfaatkan potensi alam dan sumber daya manusia yang berbasis pada nilai-nilai gotong royong 
                        dan kearifan lokal"
                    </p>
                </div>
                
                <!-- Misi -->
                <div>
                    <div class="text-center mb-6">
                        <div class="bg-blue-500 rounded-full w-20 h-20 flex items-center justify-center mx-auto mb-6">
                            <i class="fas fa-tasks text-white text-2xl"></i>
                        </div>
                        <h3 class="text-2xl font-bold mb-6">MISI</h3>
                    </div>
                    <ul class="space-y-3 text-blue-100">
                        <li class="flex items-start">
                            <i class="fas fa-arrow-right mt-1 mr-3 text-blue-300"></i>
                            <span>Meningkatkan kualitas sumber daya manusia melalui pendidikan dan pelatihan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-arrow-right mt-1 mr-3 text-blue-300"></i>
                            <span>Mengembangkan potensi ekonomi lokal dan UMKM berbasis pertanian</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-arrow-right mt-1 mr-3 text-blue-300"></i>
                            <span>Memperbaiki infrastruktur dan akses menuju daerah perbukitan</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-arrow-right mt-1 mr-3 text-blue-300"></i>
                            <span>Melestarikan budaya dan kearifan lokal masyarakat</span>
                        </li>
                        <li class="flex items-start">
                            <i class="fas fa-arrow-right mt-1 mr-3 text-blue-300"></i>
                            <span>Meningkatkan kualitas pelayanan publik dan transparansi pemerintahan</span>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <!-- About -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Padukuhan Suru</h3>
                    <p class="text-gray-400 mb-4">
                        Portal digital untuk informasi dan layanan Padukuhan Suru, Kalurahan Kampung, 
                        Kapanewon Ngawen, Kabupaten Gunung Kidul, Daerah Istimewa Yogyakarta.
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
                
                <!-- Wilayah -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Wilayah</h3>
                    <ul class="space-y-2 text-gray-400">
                        <li>Desa Kemadang</li>
                        <li>Kapanewon TanjungSari </li>
                        <li>Kabupaten Gunung Kidul</li>
                        <li>Daerah Istimewa Yogyakarta</li>
                    </ul>
                </div>
                
                <!-- Contact -->
                <div>
                    <h3 class="text-lg font-bold mb-4">Kontak</h3>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Padukuhan Suru, Desa Kemadang</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i>Kapanewon Tanjung Sari, Gunung Kidul 55853</p>
                        <p><i class="fas fa-envelope mr-2"></i>admin@desa.com</p>
                        <p><i class="fas fa-clock mr-2"></i>Senin - Jumat: 08:00 - 15:00 WIB</p>
                    </div>
                </div>
            </div>
            
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; 2025 Padukuhan Suru, Gunung Kidul. Semua hak dilindungi.</p>
            </div>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            document.getElementById('mobile-menu').classList.toggle('hidden');
        });
    </script>
</body>
</html>