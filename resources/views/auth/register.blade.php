<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Daftar - Dapur Ceria</title>
    <link href="https://fonts.googleapis.com/css2?family=Bubblegum+Sans&family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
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
                radial-gradient(circle at 80% 70%, rgba(255, 220, 120, 0.2) 0%, transparent 50%),
                repeating-linear-gradient(45deg, transparent, transparent 35px, rgba(255, 235, 153, 0.1) 35px, rgba(255, 235, 153, 0.1) 70px);
        }

        /* Floating animation */
        @keyframes float {
            0%, 100% { transform: translateY(0px) rotate(0deg); }
            50% { transform: translateY(-20px) rotate(5deg); }
        }

        @keyframes bounce-slow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes wiggle {
            0%, 100% { transform: rotate(0deg); }
            25% { transform: rotate(-5deg); }
            75% { transform: rotate(5deg); }
        }

        @keyframes spin-slow {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .float-chef {
            animation: float 3s ease-in-out infinite;
        }

        .bounce-utensil {
            animation: bounce-slow 2s ease-in-out infinite;
        }

        .wiggle-spoon {
            animation: wiggle 1.5s ease-in-out infinite;
        }

        .spin-plate {
            animation: spin-slow 8s linear infinite;
        }

        /* Input focus effects */
        .input-focus {
            transition: all 0.3s ease;
        }

        .input-focus:focus {
            transform: scale(1.02);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
        }

        /* Button hover effect */
        .btn-hover {
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-hover:before {
            content: '🎉';
            position: absolute;
            left: -30px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 20px;
            transition: all 0.3s ease;
        }

        .btn-hover:hover:before {
            left: 10px;
        }

        .btn-hover:hover {
            transform: scale(1.05);
            box-shadow: 0 10px 25px rgba(255, 152, 0, 0.4);
        }

        /* Emoji decorations */
        .emoji-deco {
            font-size: 2.5rem;
            opacity: 0.6;
            position: absolute;
            user-select: none;
        }

        .shake-on-hover:hover {
            animation: wiggle 0.5s ease-in-out;
        }

        /* Password strength indicator */
        .strength-bar {
            height: 4px;
            border-radius: 2px;
            transition: all 0.3s ease;
        }

        /* Confetti animation on success */
        @keyframes confetti-fall {
            0% { transform: translateY(-100vh) rotate(0deg); opacity: 1; }
            100% { transform: translateY(100vh) rotate(360deg); opacity: 0; }
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Decorative Emojis -->
    <div class="emoji-deco top-10 left-10 bounce-utensil">🥐</div>
    <div class="emoji-deco top-20 right-20 wiggle-spoon">🍕</div>
    <div class="emoji-deco bottom-20 left-20 float-chef">🧁</div>
    <div class="emoji-deco bottom-10 right-10 spin-plate">🍩</div>
    <div class="emoji-deco top-1/2 left-5 wiggle-spoon" style="animation-delay: 0.5s;">🍰</div>
    <div class="emoji-deco top-1/3 right-10 bounce-utensil" style="animation-delay: 0.8s;">🥧</div>
    <div class="emoji-deco top-2/3 right-1/4 float-chef" style="animation-delay: 1.2s;">🧇</div>

    <div class="w-full max-w-md relative z-10">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full p-4 shadow-lg mb-4 shake-on-hover">
                <span class="text-6xl">👩‍🍳</span>
            </div>
            <h1 class="logo-text text-5xl mb-2">
                <span class="text-white drop-shadow-lg">Dapur</span>
                <span class="text-yellow-600 drop-shadow-lg">Ceria</span>
            </h1>
            <p class="text-yellow-800 font-medium">Gabung keluarga chef ceria! 🌟</p>
        </div>

        <!-- Card Container -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-4 border-yellow-400 relative">
            <!-- Decorative top border -->
            <div class="h-3 bg-gradient-to-r from-yellow-300 via-yellow-400 to-yellow-300"></div>
            
            <!-- Form -->
            <div class="p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                    Yuk, Jadi Chef Baru! 👨‍🍳✨
                </h2>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-50 border-2 border-red-300 text-red-700 rounded-2xl">
                        <div class="flex items-center mb-2">
                            <span class="text-2xl mr-2">😥</span>
                            <span class="font-semibold">Ups, ada yang salah nih:</span>
                        </div>
                        <ul class="list-disc list-inside ml-8">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" id="registerForm">
                    @csrf

                    <!-- Name -->
                    <div class="mb-5">
                        <label for="name" class="block text-gray-700 text-sm font-semibold mb-2 flex items-center">
                            <span class="text-xl mr-2">👤</span>
                            Nama 
                        </label>
                        <input 
                            type="text" 
                            id="name" 
                            name="name" 
                            value="{{ old('name') }}"
                            required 
                            autofocus
                            class="input-focus w-full px-4 py-3 border-2 border-yellow-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                            placeholder="Nama Kamu"
                        >
                    </div>

                    <!-- Email -->
                    <div class="mb-5">
                        <label for="email" class="block text-gray-700 text-sm font-semibold mb-2 flex items-center">
                            <span class="text-xl mr-2">📧</span>
                            Email
                        </label>
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            value="{{ old('email') }}"
                            required
                            class="input-focus w-full px-4 py-3 border-2 border-yellow-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                            placeholder="chef@dapurceria.com"
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-5">
                        <label for="password" class="block text-gray-700 text-sm font-semibold mb-2 flex items-center">
                            <span class="text-xl mr-2">🔐</span>
                            Masukan Password
                        </label>
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            required
                            class="input-focus w-full px-4 py-3 border-2 border-yellow-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                            placeholder="••••••••"
                        >
                        <!-- Password Strength Indicator -->
                        <div class="mt-2 flex gap-1">
                            <div class="strength-bar flex-1 bg-gray-200" id="strength1"></div>
                            <div class="strength-bar flex-1 bg-gray-200" id="strength2"></div>
                            <div class="strength-bar flex-1 bg-gray-200" id="strength3"></div>
                            <div class="strength-bar flex-1 bg-gray-200" id="strength4"></div>
                        </div>
                        <p class="text-xs text-gray-500 mt-1 flex items-center">
                            <span class="mr-1">💪</span>
                            <span id="strengthText">Minimal 8 karakter</span>
                        </p>
                    </div>

                    <!-- Password Confirmation -->
                    <div class="mb-5">
                        <label for="password_confirmation" class="block text-gray-700 text-sm font-semibold mb-2 flex items-center">
                            <span class="text-xl mr-2">✅</span>
                            Ulangi Password
                        </label>
                        <input 
                            type="password" 
                            id="password_confirmation" 
                            name="password_confirmation" 
                            required
                            class="input-focus w-full px-4 py-3 border-2 border-yellow-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                            placeholder="••••••••"
                        >
                    </div>

                    <!-- Terms & Conditions -->
                    <div class="mb-6 bg-yellow-50 p-4 rounded-2xl border-2 border-yellow-200">
                        <label class="flex items-start cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="terms" 
                                required
                                class="w-5 h-5 text-yellow-600 border-2 border-yellow-400 rounded focus:ring-yellow-500 mt-1 cursor-pointer"
                            >
                            <span class="ml-2 text-sm text-gray-700">
                                Saya setuju dengan 
                                <a href="#" class="text-yellow-700 hover:text-yellow-900 font-semibold underline">Syarat & Ketentuan</a> 
                                dan siap masak dengan penuh cinta! 💛
                            </span>
                        </label>
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="btn-hover w-full bg-gradient-to-r from-yellow-400 to-yellow-500 text-white font-bold py-4 rounded-2xl focus:outline-none focus:ring-4 focus:ring-yellow-300 shadow-lg text-lg"
                    >
                        Daftar Sekarang! 🎊
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-6 flex items-center">
                    <div class="flex-1 border-t-2 border-yellow-200"></div>
                    <span class="px-4 text-sm text-gray-500 font-medium">atau</span>
                    <div class="flex-1 border-t-2 border-yellow-200"></div>
                </div>

                <!-- Login Link -->
                <div class="text-center bg-yellow-50 rounded-2xl p-4 border-2 border-yellow-200">
                    <p class="text-gray-700 flex items-center justify-center flex-wrap">
                        <span class="text-2xl mr-2">👋</span>
                        <span>Sudah jadi chef? </span>
                        <a href="{{ route('login') }}" class="ml-1 text-yellow-700 hover:text-yellow-900 font-bold hover:underline">
                            Login Yuk! 🔑
                        </a>
                    </p>
                </div>

                <!-- Fun Tips -->
                <div class="mt-6 bg-gradient-to-r from-yellow-50 to-orange-50 rounded-2xl p-4 border-2 border-yellow-200">
                    <p class="text-sm text-gray-700 flex items-start">
                        <span class="text-2xl mr-2">💡</span>
                        <span>
                            <strong class="text-yellow-700">Tips Chef:</strong> Password yang kuat = masakan yang sempurna! Campurkan huruf besar, kecil, angka, dan simbol ya! 🔐✨
                        </span>
                    </p>
                </div>
            </div>

            <!-- Decorative bottom border -->
            <div class="h-3 bg-gradient-to-r from-yellow-300 via-yellow-400 to-yellow-300"></div>
        </div>

        <!-- Footer -->
        <p class="text-center text-gray-700 text-sm mt-6 font-medium">
            🍳 © {{ date('Y') }} <span class="logo-text">Dapur<span class="text-yellow-600">Ceria</span></span> - Dibuat dengan ❤️
        </p>
    </div>

    <script>
        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthBars = [
            document.getElementById('strength1'),
            document.getElementById('strength2'),
            document.getElementById('strength3'),
            document.getElementById('strength4')
        ];
        const strengthText = document.getElementById('strengthText');

        passwordInput.addEventListener('input', function() {
            const password = this.value;
            let strength = 0;

            // Reset bars
            strengthBars.forEach(bar => {
                bar.style.backgroundColor = '#E5E7EB';
            });

            if (password.length >= 8) strength++;
            if (password.match(/[a-z]/) && password.match(/[A-Z]/)) strength++;
            if (password.match(/[0-9]/)) strength++;
            if (password.match(/[^a-zA-Z0-9]/)) strength++;

            const colors = ['#EF4444', '#F59E0B', '#FCD34D', '#10B981'];
            const texts = [
                '😰 Lemah banget!',
                '😐 Kurang kuat nih',
                '😊 Lumayan bagus!',
                '😍 Mantap jiwa!'
            ];

            for (let i = 0; i < strength; i++) {
                strengthBars[i].style.backgroundColor = colors[strength - 1];
            }

            if (password.length > 0) {
                strengthText.textContent = texts[strength - 1] || '😰 Lemah banget!';
            } else {
                strengthText.textContent = 'Minimal 8 karakter';
            }
        });

        // Interactive emoji decorations
        document.addEventListener('DOMContentLoaded', function() {
            const emojis = document.querySelectorAll('.emoji-deco');
            emojis.forEach(emoji => {
                emoji.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.5)';
                    this.style.transition = 'transform 0.3s ease';
                });
                emoji.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                });
            });

            // Form submission celebration
            const form = document.getElementById('registerForm');
            form.addEventListener('submit', function(e) {
                // Create confetti effect (visual only, form still submits)
                const button = form.querySelector('button[type="submit"]');
                button.innerHTML = '🎉 Yeay! Mendaftar... 🎉';
            });
        });
    </script>
</body>
</html>