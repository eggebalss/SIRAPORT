<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - Pelita Raya School</title>
    
    <!-- Google Fonts: Poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- FontAwesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Tailwind CSS (via CDN for simplicity and guaranteed styling) -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Tailwind Configuration -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Poppins', 'sans-serif'],
                    },
                    colors: {
                        brand: {
                            blue: '#2d4b81',   /* Warna biru gelap sesuai gambar */
                            light: '#aebdd9',  /* Warna biru terang untuk elemen dekoratif */
                            bg: '#f8fafc',
                        }
                    }
                }
            }
        }
    </script>
    
    <style>
        /* Animasi mengambang untuk ilustrasi */
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-15px); }
            100% { transform: translateY(0px); }
        }

        /* Menyembunyikan scrollbar agar tampilan lebih rapi */
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f1f1; 
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1; 
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8; 
        }
    </style>
</head>
<body class="bg-white lg:bg-[#fcfdff] min-h-screen font-sans relative overflow-x-hidden">

    <!-- Latar Belakang Biru Bergelombang (Untuk Layar Besar) -->
    <svg class="absolute inset-0 w-full h-full object-cover z-0 hidden lg:block pointer-events-none" preserveAspectRatio="none" viewBox="0 0 1440 1024" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M500 0C680 320 420 650 650 1024H1440V0H500Z" fill="#2d4b81"/>
    </svg>
    
    <!-- Latar Belakang Biru Solid (Untuk Mobile) -->
    <div class="absolute inset-0 bg-brand-blue z-0 block lg:hidden"></div>

    <!-- Container Utama -->
    <div class="relative z-10 flex flex-col lg:flex-row min-h-screen">
        
        <!-- Bagian Kiri (Branding & Ilustrasi) -->
        <div class="w-full lg:w-1/2 flex flex-col justify-between p-6 lg:p-12 h-screen">
            
            <!-- Logo & Judul -->
            <div class="flex items-center space-x-4 bg-white/90 backdrop-blur-sm lg:bg-transparent p-4 lg:p-0 rounded-2xl lg:rounded-none shadow-sm lg:shadow-none mb-8 lg:mb-0 z-20 transition-all">
                <!-- Tempat Logo (Bisa diganti dengan tag img saat logo sudah siap) -->
                <div class="w-16 h-16 sm:w-20 sm:h-20 rounded-full shadow-lg flex items-center justify-center border-2 border-white overflow-hidden bg-gradient-to-br from-orange-400 to-orange-500 shrink-0 relative">
                    <!-- Placeholder sementara -->
                    <img src="{{ asset('images/logopelita1.png') }}" class="w-12 h-12">
                </div>
                <div>
                    <h1 class="text-2xl sm:text-3xl font-bold text-brand-blue leading-tight tracking-tight">Pelita Raya</h1>
                    <h2 class="text-xl sm:text-2xl font-medium text-brand-blue/80 leading-tight">School</h2>
                </div>
            </div>

            <!-- Ilustrasi Tengah -->
            <div class="flex-1 flex items-center justify-center relative hidden lg:flex">
                <!-- Elemen Blob/Bentuk Abstrak di belakang ilustrasi -->
                <svg class="absolute w-[150%] max-w-[800px] -left-[20%] -top-[10%] z-0 opacity-40 text-brand-light drop-shadow-xl animate-pulse" style="animation-duration: 8s;" viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg">
                    <path fill="currentColor" d="M42.7,-73.4C55.9,-67.2,67.6,-56.3,76.5,-43.3C85.4,-30.3,91.5,-15.1,91.5,0C91.5,15.1,85.4,30.3,76.5,43.3C67.6,56.3,55.9,67.2,42.7,73.4C29.6,79.5,14.8,80.9,0.3,80.3C-14.2,79.7,-28.4,77.1,-41.7,70.9C-55,64.7,-67.3,54.8,-75.6,41.9C-83.9,29,-88.2,14.5,-88.2,0C-88.2,-14.5,-83.9,-29,-75.6,-41.9C-67.3,-54.8,-55,-64.7,-41.7,-70.9C-28.4,-77.1,-14.2,-79.7,0.3,-80.3C14.8,-80.9,29.6,-79.5,42.7,-73.4Z" transform="translate(100 100)" />
                </svg>
                <div class="absolute w-[60%] h-[60%] bg-white rounded-full opacity-60 filter blur-3xl z-0 mix-blend-overlay"></div>
                
                <!-- Gambar Ilustrasi Placeholder (Ganti dengan aset ilustrasi Anda) -->
                <!-- URL ini menggunakan ilustrasi gratis untuk demonstrasi -->
                <img src="{{ asset('images/ilustrasi.png') }}" 
                     alt="Login Illustration" 
                     class="w-full max-w-lg relative z-10 animate-float drop-shadow-[0_20px_50px_rgba(0,0,0,0.15)]">
            </div>

            <!-- Footer (Hanya muncul di Desktop) -->
            <div class="hidden lg:block text-sm text-gray-400 font-medium z-10">
                &copy; {{ date('Y') }} Pelita Raya School. All rights reserved.
            </div>
        </div>

        <!-- Bagian Kanan (Form Login) -->
        <div class="w-full lg:w-1/2 flex flex-col justify-center items-center p-6 lg:p-12 xl:p-24 relative z-10 lg:pl-16">
            
            <div class="w-full max-w-md backdrop-blur-sm lg:backdrop-blur-none bg-white/10 lg:bg-transparent p-8 lg:p-0 rounded-3xl lg:rounded-none shadow-2xl lg:shadow-none border border-white/20 lg:border-none">
                
                <!-- Judul Form -->
                <div class="text-center mb-10">
                    <h2 class="text-4xl lg:text-5xl font-bold text-white mb-3 tracking-wide">Masuk</h2>
                </div>

                <!-- Form Login -->
                <form action="{{ route('login.post') }}" method="POST" class="space-y-6">
                    @csrf
                    
                    @if($errors->any())
                        <div class="bg-red-500/20 border border-red-500 text-white px-4 py-3 rounded-lg text-sm mb-4">
                            {{ $errors->first() }}
                        </div>
                    @endif

                    <!-- Input Nama Pengguna -->
                    <div class="space-y-2">
                        <label for="username" class="block text-white/90 font-medium text-sm ml-4">Nama Pengguna</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none z-10">
                                <i class="fa-solid fa-user text-gray-400 group-focus-within:text-brand-blue transition-colors duration-300"></i>
                            </div>
                            <input type="text" id="username" name="username" value="{{ old('username') }}"
                                class="block w-full pl-14 pr-6 py-3.5 bg-white border-2 border-transparent rounded-full text-gray-800 placeholder-gray-400 focus:border-blue-300 focus:ring-4 focus:ring-blue-300/30 focus:outline-none transition-all shadow-lg text-base" 
                                placeholder="Nama Pengguna" required>
                        </div>
                    </div>

                    <!-- Input Kata Sandi -->
                    <div class="space-y-2">
                        <label for="password" class="block text-white/90 font-medium text-sm ml-4">Kata Sandi</label>
                        <div class="relative group">
                            <div class="absolute inset-y-0 left-0 pl-5 flex items-center pointer-events-none z-10">
                                <i class="fa-solid fa-lock text-gray-400 group-focus-within:text-brand-blue transition-colors duration-300"></i>
                            </div>
                            <input type="password" id="password" name="password" 
                                class="block w-full pl-14 pr-14 py-3.5 bg-white border-2 border-transparent rounded-full text-gray-800 placeholder-gray-400 focus:border-blue-300 focus:ring-4 focus:ring-blue-300/30 focus:outline-none transition-all shadow-lg text-base" 
                                placeholder="Kata Sandi" required>
                            
                            <!-- Tombol Toggle Password (Ikon Mata) -->
                            <button type="button" class="absolute inset-y-0 right-0 pr-5 flex items-center text-gray-400 hover:text-gray-700 focus:outline-none transition-colors" title="Tampilkan/Sembunyikan Sandi">
                                <i class="fa-regular fa-eye" id="togglePassword"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Tombol Submit -->
                    <div class="pt-6 flex justify-center">
                        <button type="submit" 
                            class="py-3 px-12 bg-white hover:bg-blue-50 text-brand-blue font-bold text-lg rounded-full shadow-[0_8px_20px_rgba(0,0,0,0.15)] hover:shadow-[0_12px_25px_rgba(0,0,0,0.2)] hover:-translate-y-1 transform transition-all duration-300 focus:outline-none focus:ring-4 focus:ring-white focus:ring-opacity-50">
                            Masuk
                        </button>
                    </div>
                </form>
                
                <!-- Footer Mobile -->
                <div class="mt-12 text-center block lg:hidden text-sm text-white/60 font-medium">
                    &copy; {{ date('Y') }} Pelita Raya School.
                </div>
            </div>
            
        </div>

    </div>

    <!-- Script Interaktif -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Script untuk toggle visibility kata sandi
            const togglePassword = document.getElementById('togglePassword');
            const password = document.getElementById('password');

            if(togglePassword && password) {
                togglePassword.addEventListener('click', function () {
                    // Toggle tipe input
                    const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
                    password.setAttribute('type', type);
                    
                    // Toggle ikon mata
                    this.classList.toggle('fa-eye');
                    this.classList.toggle('fa-eye-slash');
                    
                    // Tambahkan efek animasi kecil saat di-klik
                    this.style.transform = 'scale(0.8)';
                    setTimeout(() => {
                        this.style.transform = 'scale(1)';
                    }, 150);
                });
            }
        });
    </script>
</body>
</html>
