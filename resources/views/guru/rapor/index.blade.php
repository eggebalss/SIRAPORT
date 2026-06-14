@extends('layouts.app')
@section('title', 'Pilih Kelas Wali')

@section('content')
<div class="mb-6">
    <h2 class="text-xl font-bold text-gray-800">Cetak Rapor Kelas Binaan</h2>
    <p class="text-sm text-gray-500 mt-1">Silakan pilih kelas binaan Anda untuk melihat dan mencetak rekapitulasi nilai rapor.</p>
</div>

@if($daftarKelasWali->isEmpty())
    
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center flex flex-col items-center justify-center min-h-[50vh]">
        <div class="w-20 h-20 bg-gray-50 text-gray-400 rounded-full flex items-center justify-center mb-6">
            <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
        </div>
        <h3 class="text-xl font-bold text-gray-800 mb-2">Akses Terbatas</h3>
        <p class="text-gray-500 max-w-md mx-auto">Anda tidak tercatat menjadi wali kelas di kelas manapun pada sistem. Menu Cetak Rapor ini hanya dapat diakses oleh Guru yang ditugaskan sebagai Wali Kelas.</p>
    </div>

@else

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($daftarKelasWali as $kelas)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden hover:shadow-md transition">
            <div class="p-6">
                <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-800 mb-1">{{ $kelas->nama_kelas }}</h3>
                <p class="text-sm text-gray-500 mb-6">Sebagai Wali Kelas</p>
                
                <a href="{{ route('guru.rapor.show', $kelas->id) }}" class="inline-block w-full text-center px-4 py-2 rounded-lg text-sm font-semibold shadow-sm transition bg-[#24426b] hover:bg-[#1a3150] text-white">
                    Buka Data Rapor
                </a>
            </div>
        </div>
        @endforeach
    </div>

@endif
@endsection