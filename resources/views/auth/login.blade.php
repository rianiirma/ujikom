<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - Dapur Ceria</title>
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
                radial-gradient(circle at 80% 70%, rgba(255, 220, 120, 0.2) 0%, transparent 50%);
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

        .float-chef {
            animation: float 3s ease-in-out infinite;
        }

        .bounce-utensil {
            animation: bounce-slow 2s ease-in-out infinite;
        }

        .wiggle-spoon {
            animation: wiggle 1.5s ease-in-out infinite;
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
            content: '🍳';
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
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4 relative overflow-hidden">
    
    <!-- Decorative Emojis -->
    <div class="emoji-deco top-10 left-10 float-chef">🧑‍🍳</div>
    <div class="emoji-deco top-20 right-20 bounce-utensil">🥘</div>
    <div class="emoji-deco bottom-20 left-20 wiggle-spoon">🥄</div>
    <div class="emoji-deco bottom-10 right-10 float-chef" style="animation-delay: 1s;">🍴</div>
    <div class="emoji-deco top-1/2 left-5 bounce-utensil" style="animation-delay: 0.5s;">🥗</div>
    <div class="emoji-deco top-1/3 right-10 wiggle-spoon" style="animation-delay: 0.8s;">🍲</div>

    <div class="w-full max-w-md relative z-10">
        <!-- Logo & Title -->
        <div class="text-center mb-8">
            <div class="inline-block bg-white rounded-full p-4 shadow-lg mb-4 shake-on-hover">
                <span class="text-6xl">👨‍🍳</span>
            </div>
            <h1 class="logo-text text-5xl mb-2">
                <span class="text-white drop-shadow-lg">Dapur</span>
                <span class="text-yellow-600 drop-shadow-lg">Ceria</span>
            </h1>
            <p class="text-yellow-800 font-medium">Masak dengan hati, sajikan dengan cinta! 💛</p>
        </div>

        <!-- Card Container -->
        <div class="bg-white rounded-3xl shadow-2xl overflow-hidden border-4 border-yellow-400 relative">
            <!-- Decorative top border -->
            <div class="h-3 bg-gradient-to-r from-yellow-300 via-yellow-400 to-yellow-300"></div>
            
            <!-- Form -->
            <div class="p-8">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">
                    Yuk, Masuk Ke Dapur! 🍽️
                </h2>

                @if (session('status'))
                    <div class="mb-4 p-4 bg-green-50 border-2 border-green-300 text-green-700 rounded-2xl flex items-center">
                        <span class="text-2xl mr-2">✅</span>
                        <span>{{ session('status') }}</span>
                    </div>
                @endif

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

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <!-- Email -->
                    <div class="mb-6">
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
                            autofocus
                            class="input-focus w-full px-4 py-3 border-2 border-yellow-300 rounded-2xl focus:outline-none focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 transition"
                            placeholder="ceria@dapurceria.com"
                        >
                    </div>

                    <!-- Password -->
                    <div class="mb-6">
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
                    </div>

                    <!-- Remember Me & Forgot Password -->
                    <div class="flex items-center justify-between mb-6">
                        <label class="flex items-center cursor-pointer">
                            <input 
                                type="checkbox" 
                                name="remember" 
                                class="w-5 h-5 text-yellow-600 border-2 border-yellow-400 rounded focus:ring-yellow-500 cursor-pointer"
                            >
                            <span class="ml-2 text-sm text-gray-700 font-medium">Ingat aku ya! 😊</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm text-yellow-700 hover:text-yellow-900 font-semibold hover:underline">
                                Lupa Password? 🤔
                            </a>
                        @endif
                    </div>

                    <!-- Submit Button -->
                    <button 
                        type="submit" 
                        class="btn-hover w-full bg-gradient-to-r from-yellow-400 to-yellow-500 text-white font-bold py-4 rounded-2xl focus:outline-none focus:ring-4 focus:ring-yellow-300 shadow-lg text-lg"
                    >
                        Masuk ke Dapur! ✨
                    </button>
                </form>

                <!-- Divider -->
                <div class="my-6 flex items-center">
                    <div class="flex-1 border-t-2 border-yellow-200"></div>
                    <span class="px-4 text-sm text-gray-500 font-medium">atau</span>
                    <div class="flex-1 border-t-2 border-yellow-200"></div>
                </div>

                <!-- Register Link -->
                <div class="text-center bg-yellow-50 rounded-2xl p-4 border-2 border-yellow-200">
                    <p class="text-gray-700 flex items-center justify-center flex-wrap">
                        <span>Belum punya akun? </span>
                        <a href="{{ route('register') }}" class="ml-1 text-yellow-700 hover:text-yellow-900 font-bold hover:underline">
                            Daftar Yuk! 
                        </a>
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
        // Add more interactive fun!
        document.addEventListener('DOMContentLoaded', function() {
            // Emoji follow cursor on hover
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

            // Add sparkle effect on input focus
            const inputs = document.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.style.borderColor = '#FFC107';
                });
            });
        });
    </script>
</body>
</html>