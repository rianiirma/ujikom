<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Admin - Dapur Ceria</title>
    <link href="https://fonts.googleapis.com/css2?family=Bubblegum+Sans&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
        }
        
        .logo-text {
            font-family: 'Bubblegum Sans', cursive;
        }

        .bg-pattern {
            background-color: #FFF9E6;
            background-image: 
                radial-gradient(circle at 20% 30%, rgba(255, 235, 153, 0.3) 0%, transparent 50%),
                radial-gradient(circle at 80% 70%, rgba(255, 220, 120, 0.2) 0%, transparent 50%);
        }

        /* Animations */
        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-3deg); }
            75% { transform: rotate(3deg); }
        }

        .slide-down {
            animation: slideDown 0.5s ease-out forwards;
        }

        .fade-in {
            animation: fadeIn 0.6s ease-out forwards;
        }

        .card-hover {
            transition: all 0.3s ease;
        }

        .card-hover:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(255, 193, 7, 0.3);
        }

        .emoji-float {
            animation: float 3s ease-in-out infinite;
        }

        .emoji-bounce {
            animation: bounce-slow 2s ease-in-out infinite;
        }

        /* Sidebar */
        .sidebar {
            transition: all 0.3s ease;
        }

        .menu-item {
            transition: all 0.3s ease;
        }

        .menu-item:hover {
            transform: translateX(5px);
            background: linear-gradient(to right, #FEF3C7, #FDE68A);
        }

        .menu-item.active {
            background: linear-gradient(to right, #FDE047, #FCD34D);
            font-weight: 600;
        }

        /* Stats number animation */
        @keyframes countUp {
            from {
                opacity: 0;
                transform: scale(0.5);
            }
            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .stat-number {
            animation: countUp 0.6s ease-out forwards;
        }

        /* Welcome banner */
        .welcome-gradient {
            background: linear-gradient(135deg, #FCD34D 0%, #FBBF24 50%, #F59E0B 100%);
        }

        /* Chart placeholder styles */
        .chart-bar {
            transition: all 0.3s ease;
        }

        .chart-bar:hover {
            transform: scaleY(1.1);
            filter: brightness(1.1);
        }
    </style>
</head>
<body class="bg-pattern min-h-screen">
    
    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="sidebar w-64 bg-white border-r-4 border-yellow-400 shadow-xl flex flex-col">
            <!-- Logo -->
            <div class="p-6 border-b-4 border-yellow-200 bg-gradient-to-br from-yellow-50 to-white">
                <div class="flex items-center justify-center mb-2">
                    <span class="text-5xl emoji-bounce">👨‍🍳</span>
                </div>
                <h1 class="logo-text text-3xl text-center">
                    <span class="text-gray-800">Dapur</span>
                    <span class="text-yellow-600">Ceria</span>
                </h1>
                <p class="text-xs text-center text-gray-600 mt-1">Admin Dashboard</p>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4 overflow-y-auto">
                <div class="space-y-2">
                    <a href="#" class="menu-item active flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">🏠</span>
                        <span>Dashboard</span>
                    </a>
                    <a href="#" class="menu-item flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">📋</span>
                        <span>Resep</span>
                    </a>
                    <a href="#" class="menu-item flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">👥</span>
                        <span>Pengguna</span>
                    </a>
                    <a href="#" class="menu-item flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">🍽️</span>
                        <span>Kategori</span>
                    </a>
                    <a href="#" class="menu-item flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">💬</span>
                        <span>Komentar</span>
                    </a>
                    <a href="#" class="menu-item flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">⭐</span>
                        <span>Rating</span>
                    </a>
                    <a href="#" class="menu-item flex items-center p-3 rounded-xl text-gray-700">
                        <span class="text-2xl mr-3">⚙️</span>
                        <span>Pengaturan</span>
                    </a>
                </div>
            </nav>

            <!-- User Profile -->
            <div class="p-4 border-t-4 border-yellow-200 bg-yellow-50">
                <div class="flex items-center space-x-3">
                    <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-400 rounded-full flex items-center justify-center text-2xl">
                        👤
                    </div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-800 text-sm">{{ Auth::user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-gray-600">Super Admin</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 text-xl" title="Logout">
                            🚪
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-y-auto">
            <!-- Header -->
            <header class="bg-white border-b-4 border-yellow-400 shadow-md sticky top-0 z-10">
                <div class="px-8 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-2xl font-bold text-gray-800">Dashboard Overview</h2>
                            <p class="text-sm text-gray-600">Selamat datang kembali, Chef! 👋</p>
                        </div>
                        <div class="flex items-center space-x-4">
                            <!-- Notifications -->
                            <button class="relative p-3 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition">
                                <span class="text-2xl">🔔</span>
                                <span class="absolute top-2 right-2 w-3 h-3 bg-red-500 rounded-full border-2 border-white"></span>
                            </button>
                            <!-- Date -->
                            <div class="bg-yellow-50 px-4 py-2 rounded-xl">
                                <p class="text-sm font-semibold text-gray-700">📅 {{ date('d M Y') }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="p-8">
                <!-- Welcome Banner -->
                <div class="welcome-gradient rounded-3xl p-8 mb-8 shadow-2xl border-4 border-yellow-300 slide-down">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-3xl font-bold text-white mb-2">
                                Halo, {{ Auth::user()->name ?? 'Chef' }}! 🎉
                            </h3>
                            <p class="text-yellow-100 text-lg">
                                Yuk semangat masak hari ini! Ada banyak resep baru yang menanti 🍳✨
                            </p>
                        </div>
                        <div class="text-8xl emoji-float">
                            🧑‍🍳
                        </div>
                    </div>
                </div>

                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                    <!-- Card 1: Total Resep -->
                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-4 border-yellow-300 fade-in" style="animation-delay: 0.1s;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-orange-400 rounded-2xl flex items-center justify-center text-3xl">
                                📋
                            </div>
                            <span class="text-yellow-600 text-sm font-semibold bg-yellow-50 px-3 py-1 rounded-full">
                                +12%
                            </span>
                        </div>
                        <h4 class="text-gray-600 text-sm font-medium mb-1">Total Resep</h4>
                        <p class="stat-number text-4xl font-bold text-gray-800">248</p>
                        <p class="text-xs text-gray-500 mt-2">📈 Dari bulan lalu</p>
                    </div>

                    <!-- Card 2: Total Users -->
                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-4 border-green-300 fade-in" style="animation-delay: 0.2s;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-green-400 to-emerald-400 rounded-2xl flex items-center justify-center text-3xl">
                                👥
                            </div>
                            <span class="text-green-600 text-sm font-semibold bg-green-50 px-3 py-1 rounded-full">
                                +24%
                            </span>
                        </div>
                        <h4 class="text-gray-600 text-sm font-medium mb-1">Total Pengguna</h4>
                        <p class="stat-number text-4xl font-bold text-gray-800" style="animation-delay: 0.2s;">1,543</p>
                        <p class="text-xs text-gray-500 mt-2">🚀 Pengguna aktif</p>
                    </div>

                    <!-- Card 3: Komentar -->
                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-4 border-blue-300 fade-in" style="animation-delay: 0.3s;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-blue-400 to-cyan-400 rounded-2xl flex items-center justify-center text-3xl">
                                💬
                            </div>
                            <span class="text-blue-600 text-sm font-semibold bg-blue-50 px-3 py-1 rounded-full">
                                +8%
                            </span>
                        </div>
                        <h4 class="text-gray-600 text-sm font-medium mb-1">Komentar Baru</h4>
                        <p class="stat-number text-4xl font-bold text-gray-800" style="animation-delay: 0.3s;">892</p>
                        <p class="text-xs text-gray-500 mt-2">💭 Minggu ini</p>
                    </div>

                    <!-- Card 4: Rating -->
                    <div class="card-hover bg-white rounded-2xl p-6 shadow-lg border-4 border-purple-300 fade-in" style="animation-delay: 0.4s;">
                        <div class="flex items-center justify-between mb-4">
                            <div class="w-14 h-14 bg-gradient-to-br from-purple-400 to-pink-400 rounded-2xl flex items-center justify-center text-3xl">
                                ⭐
                            </div>
                            <span class="text-purple-600 text-sm font-semibold bg-purple-50 px-3 py-1 rounded-full">
                                4.8/5
                            </span>
                        </div>
                        <h4 class="text-gray-600 text-sm font-medium mb-1">Rating Rata-rata</h4>
                        <p class="stat-number text-4xl font-bold text-gray-800" style="animation-delay: 0.4s;">4.8</p>
                        <p class="text-xs text-gray-500 mt-2">⭐⭐⭐⭐⭐</p>
                    </div>
                </div>

                <!-- Charts & Activity Section -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
                    <!-- Popular Recipes Chart -->
                    <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-lg border-4 border-yellow-300">
                        <div class="flex items-center justify-between mb-6">
                            <h3 class="text-xl font-bold text-gray-800 flex items-center">
                                <span class="text-2xl mr-2">📊</span>
                                Resep Paling Populer
                            </h3>
                            <select class="bg-yellow-50 border-2 border-yellow-200 rounded-xl px-4 py-2 text-sm font-medium focus:outline-none focus:ring-2 focus:ring-yellow-400">
                                <option>7 Hari Terakhir</option>
                                <option>30 Hari Terakhir</option>
                                <option>Bulan Ini</option>
                            </select>
                        </div>
                        
                        <!-- Simple Bar Chart -->
                        <div class="space-y-4">
                            <div class="flex items-center">
                                <div class="w-32 text-sm font-medium text-gray-700">Nasi Goreng 🍛</div>
                                <div class="flex-1 ml-4">
                                    <div class="h-8 bg-gradient-to-r from-yellow-300 to-yellow-500 rounded-lg chart-bar" style="width: 95%;"></div>
                                </div>
                                <div class="ml-4 text-sm font-bold text-gray-800">856</div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 text-sm font-medium text-gray-700">Soto Ayam 🍲</div>
                                <div class="flex-1 ml-4">
                                    <div class="h-8 bg-gradient-to-r from-green-300 to-green-500 rounded-lg chart-bar" style="width: 82%;"></div>
                                </div>
                                <div class="ml-4 text-sm font-bold text-gray-800">734</div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 text-sm font-medium text-gray-700">Rendang 🥘</div>
                                <div class="flex-1 ml-4">
                                    <div class="h-8 bg-gradient-to-r from-orange-300 to-orange-500 rounded-lg chart-bar" style="width: 78%;"></div>
                                </div>
                                <div class="ml-4 text-sm font-bold text-gray-800">698</div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 text-sm font-medium text-gray-700">Gado-Gado 🥗</div>
                                <div class="flex-1 ml-4">
                                    <div class="h-8 bg-gradient-to-r from-blue-300 to-blue-500 rounded-lg chart-bar" style="width: 65%;"></div>
                                </div>
                                <div class="ml-4 text-sm font-bold text-gray-800">582</div>
                            </div>
                            <div class="flex items-center">
                                <div class="w-32 text-sm font-medium text-gray-700">Bakso 🍜</div>
                                <div class="flex-1 ml-4">
                                    <div class="h-8 bg-gradient-to-r from-purple-300 to-purple-500 rounded-lg chart-bar" style="width: 58%;"></div>
                                </div>
                                <div class="ml-4 text-sm font-bold text-gray-800">521</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Activity -->
                    <div class="bg-white rounded-2xl p-6 shadow-lg border-4 border-green-300">
                        <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                            <span class="text-2xl mr-2">🔥</span>
                            Aktivitas Terbaru
                        </h3>
                        <div class="space-y-4">
                            <div class="flex items-start space-x-3 p-3 bg-yellow-50 rounded-xl hover:bg-yellow-100 transition">
                                <span class="text-2xl">👤</span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Budi mendaftar</p>
                                    <p class="text-xs text-gray-500">2 menit lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-green-50 rounded-xl hover:bg-green-100 transition">
                                <span class="text-2xl">📋</span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Resep baru ditambahkan</p>
                                    <p class="text-xs text-gray-500">15 menit lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-blue-50 rounded-xl hover:bg-blue-100 transition">
                                <span class="text-2xl">💬</span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">5 komentar baru</p>
                                    <p class="text-xs text-gray-500">1 jam lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-purple-50 rounded-xl hover:bg-purple-100 transition">
                                <span class="text-2xl">⭐</span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">Rating 5 bintang diterima</p>
                                    <p class="text-xs text-gray-500">2 jam lalu</p>
                                </div>
                            </div>
                            <div class="flex items-start space-x-3 p-3 bg-orange-50 rounded-xl hover:bg-orange-100 transition">
                                <span class="text-2xl">🎉</span>
                                <div class="flex-1">
                                    <p class="text-sm font-medium text-gray-800">1000 users tercapai!</p>
                                    <p class="text-xs text-gray-500">3 jam lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-2xl p-6 shadow-lg border-4 border-yellow-300">
                    <h3 class="text-xl font-bold text-gray-800 mb-6 flex items-center">
                        <span class="text-2xl mr-2">⚡</span>
                        Quick Actions
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <button class="p-6 bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-2xl border-2 border-yellow-300 hover:shadow-lg transition text-center">
                            <span class="text-4xl mb-2 block">➕</span>
                            <span class="text-sm font-semibold text-gray-800">Tambah Resep</span>
                        </button>
                        <button class="p-6 bg-gradient-to-br from-green-50 to-green-100 rounded-2xl border-2 border-green-300 hover:shadow-lg transition text-center">
                            <span class="text-4xl mb-2 block">👥</span>
                            <span class="text-sm font-semibold text-gray-800">Kelola User</span>
                        </button>
                        <button class="p-6 bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl border-2 border-blue-300 hover:shadow-lg transition text-center">
                            <span class="text-4xl mb-2 block">📊</span>
                            <span class="text-sm font-semibold text-gray-800">Lihat Laporan</span>
                        </button>
                        <button class="p-6 bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl border-2 border-purple-300 hover:shadow-lg transition text-center">
                            <span class="text-4xl mb-2 block">⚙️</span>
                            <span class="text-sm font-semibold text-gray-800">Pengaturan</span>
                        </button>
                    </div>
                </div>

            </div>
        </main>
    </div>

    <script>
        // Add interactivity
        document.addEventListener('DOMContentLoaded', function() {
            // Animate numbers on load
            const statNumbers = document.querySelectorAll('.stat-number');
            statNumbers.forEach((num, index) => {
                setTimeout(() => {
                    num.style.opacity = '0';
                    num.style.transform = 'scale(0.5)';
                    setTimeout(() => {
                        num.style.transition = 'all 0.6s ease-out';
                        num.style.opacity = '1';
                        num.style.transform = 'scale(1)';
                    }, 100);
                }, index * 100);
            });

            // Chart bar hover effects are handled by CSS
            console.log('🎉 Dashboard Dapur Ceria siap digunakan!');
        });
    </script>
</body>
</html>