<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - SiRapor Pelita Raya</title>
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <script src="https://cdn.tailwindcss.com"></script> --}}
</head>

<body class="flex h-screen bg-gray-50 antialiased font-sans text-gray-800">

    <aside class="w-64 bg-white shadow-lg flex flex-col">
        
        <div class="p-6 flex items-center gap-3 border-b border-gray-100">
            <img src="{{ asset('images/logopelita1.png') }}" class="w-8 h-8">
            <h3 class="text-xl font-bold text-blue-900">Pelita Raya</h3>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-2 overflow-y-auto">
            
            @if(auth()->user()->role === 'kurikulum')
                <a href="{{ route('kurikulum.dashboard') }}" class="block px-4 py-2.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition font-medium">Beranda</a>
                <a href="{{ route('kurikulum.validasi.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('kurikulum.validasi.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Validasi Data </a>
                <a href="{{ route('kurikulum.pemetaan.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('kurikulum.pemetaan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Pemetaan Mengajar </a>
                <div class="pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider px-4">Master Data</div>
                <a href="{{ route('kurikulum.jurusan.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('kurikulum.jurusan.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Data Jurusan </a>
                                <a href="{{ route('kurikulum.guru.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('kurikulum.guru.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Data Guru </a>
                <a href="{{ route('kurikulum.kelas.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('kurikulum.kelas.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Data Kelas </a>
                <a href="{{ route('kurikulum.siswa.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('kurikulum.siswa.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Data Siswa </a>
                <a href="{{ route('kurikulum.mapel.index') }}" class="block px-4 py-2.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition font-medium">Data Pelajaran</a>
            
            @elseif(auth()->user()->role === 'guru')
                <a href="{{ route('guru.dashboard') }}" class="block px-4 py-2.5 rounded-lg text-gray-600 hover:bg-blue-50 hover:text-blue-700 transition font-medium">Beranda</a>
                <div class="pt-4 pb-2 text-xs font-semibold text-gray-400 uppercase tracking-wider px-4">Akademik</div>
                <a href="{{ route('guru.penilaian.kelas') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('guru.penilaian.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Input Nilai </a>
                <a href="{{ route('guru.rapor.index') }}" class="block px-4 py-2.5 rounded-lg transition font-medium {{ request()->routeIs('guru.rapor.*') ? 'bg-blue-50 text-blue-700' : 'text-gray-600 hover:bg-blue-50 hover:text-blue-700' }}"> Cetak Rapor </a>
            @endif

        </nav>

        <div class="p-4 border-t border-gray-100">
            <button onclick="openModal('logoutConfirmationModal')" class="w-full flex justify-center items-center gap-2 bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 px-4 rounded-lg transition duration-200 shadow-sm shadow-red-100">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                Keluar Aplikasi
            </button>
        </div>
    </aside>

    <div class="flex-1 flex flex-col overflow-hidden">
        
        <header class="bg-white px-6 py-4 flex justify-between items-center shadow-sm z-10">
            <div class="flex items-center gap-4">
                <button class="text-gray-500 hover:text-gray-700 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
                <h2 class="text-2xl font-semibold text-gray-800 m-0">@yield('title')</h2> 
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right">
                    <div class="font-bold text-gray-800">{{ auth()->user()->nama_lengkap }}</div>
                    <div class="text-xs text-gray-500">{{ auth()->user()->role === 'kurikulum' ? 'Wakil Kurikulum' : 'Wali Kelas / Guru' }}</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center text-blue-700 font-bold border border-blue-200">
                    {{ substr(auth()->user()->nama_lengkap, 0, 1) }}
                </div>
            </div>
        </header>

        <main class="flex-1 p-6 overflow-y-auto">
            @yield('content')
        </main>

    </div>

    <!-- Modal Konfirmasi Logout -->
    <div id="logoutConfirmationModal" class="fixed inset-0 z-50 hidden bg-gray-900/20 backdrop-blur-sm flex items-center justify-center">
        <div class="bg-white rounded-xl shadow-lg w-full max-w-md p-6 text-center animate-fade-in">
            <div class="w-16 h-16 bg-amber-100 text-amber-600 rounded-full flex items-center justify-center mb-4 mx-auto">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            
            <h2 class="text-xl font-bold mb-2 text-gray-800">Konfirmasi Keluar</h2>
            <p class="text-gray-500 mb-8">Apakah anda yakin ingin keluar dari Sistem Informasi SiRapor? Anda harus memasukkan username dan password kembali untuk masuk.</p>
            
            <form action="{{ route('logout') }}" method="POST" class="flex justify-center gap-3">
                @csrf
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-8 py-2.5 rounded-lg font-medium shadow transition">
                    Ya, Keluar
                </button>
                <button type="button" onclick="closeModal('logoutConfirmationModal')" class="bg-white hover:bg-gray-50 text-gray-800 px-8 py-2.5 rounded-lg font-medium shadow-sm border border-gray-200 transition">
                    Batal
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        function openModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.remove('hidden');
            }
        }

        function closeModal(id) {
            const modal = document.getElementById(id);
            if (modal) {
                modal.classList.add('hidden');
            }
        }
    </script>

</body>
</html>