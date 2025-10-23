@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-white">
            Selamat Datang Kembali, <span class="text-red-400">{{ request('username') }}</span>!
        </h1>
        <p class="text-gray-400 text-lg mt-1">
            Berikut adalah ringkasan aktivitas perpustakaan Anda hari ini.
        </p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        
        <div class="bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Buku</h3>
            <p class="text-4xl font-bold text-red-400 mt-2">{{ $stats['total_buku'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Buku di Inventaris</p>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Total Anggota</h3>
            <p class="text-4xl font-bold text-red-400 mt-2">{{ $stats['total_anggota'] }}</p>
            <p class="text-xs text-gray-500 mt-1">Anggota Terdaftar</p>
        </div>

        <div class="bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-sm font-medium text-gray-400 uppercase tracking-wider">Buku Dipinjam</h3>
            <p class="text-4xl font-bold text-red-400 mt-2">{{ $stats['buku_dipinjam'] }}</s>
            <p class="text-xs text-gray-500 mt-1">Status Saat Ini</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <div class="lg:col-span-1 bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold text-white mb-4">Aksi Cepat</h3>
            <div class="space-y-4">
                <a href="/pengelolaan?username={{ request('username') }}" 
                   class="block w-full text-center py-3 px-4 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                   Kelola Inventaris Buku
                </a>
                <a href="#" 
                   class="block w-full text-center py-3 px-4 bg-gray-700 hover:bg-gray-600 text-gray-200 font-medium rounded-lg transition-colors">
                   Tambah Anggota Baru (Demo)
                </a>
                <a href="/profile?username={{ request('username') }}" 
                   class="block w-full text-center py-3 px-4 bg-gray-700 hover:bg-gray-600 text-gray-200 font-medium rounded-lg transition-colors">
                   Lihat Profil Saya
                </a>
            </div>
        </div>

        <div class="lg:col-span-2 bg-gray-800 rounded-lg shadow-lg p-6">
            <h3 class="text-xl font-semibold text-white mb-4">Aktivitas Terbaru</h3>
            <div class="divide-y divide-gray-700">
                
                @foreach ($aktivitas as $item)
                <div class="py-4">
                    <p class="text-sm font-medium text-gray-100">{{ $item['info'] }}</T>
                    <span class="text-xs text-gray-400">{{ $item['waktu'] }}</span>
                </div>
                @endforeach

            </div>
        </div>
        
    </div>
@endsection