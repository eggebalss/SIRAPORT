@extends('layouts.app')

@section('title', 'Dasbor Kurikulum')

@section('content')
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang, Admin Kurikulum</h2>
        <p class="text-gray-600 mt-1">Sistem Manajemen Akademik & Nilai Pelita Raya School</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 border-l-4 border-l-emerald-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Total Guru</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">24</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 border-l-4 border-l-blue-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Mata Pelajaran</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">15</p>
        </div>
        
        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 border-l-4 border-l-amber-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Total Siswa</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">350</p>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100 border-l-4 border-l-purple-500">
            <h3 class="text-gray-500 text-sm font-semibold uppercase tracking-wider">Kelas Aktif</h3>
            <p class="text-3xl font-bold text-gray-800 mt-2">12</p>
        </div>

    </div>

    <div class="bg-white rounded-xl shadow-sm p-6 border border-gray-100">
        <h3 class="text-lg font-semibold text-gray-800 mb-4">Aktivitas Terkini</h3>
        <p class="text-gray-600">
            Gunakan menu di samping kiri untuk mulai mengatur Master Data, seperti menginput mata pelajaran, mendaftarkan guru, dan mengatur pemetaan mengajar.
        </p>
    </div>
@endsection