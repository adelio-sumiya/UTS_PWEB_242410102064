@extends('layouts.app')

@section('title', 'Tambah Buku Baru')

@section('content')
    <div class="mb-6">
        <h1 class="text-4xl font-bold text-white">Tambah Inventaris Buku</h1>
        <p class="text-gray-400 mt-2">Isi form di bawah untuk menambahkan buku baru ke inventaris.</p>
    </div>

    <div class="bg-gray-800 p-8 rounded-lg shadow-xl w-full max-w-2xl">

        @if ($errors->any())
            <div class="bg-red-900 border border-red-700 text-red-200 px-4 py-3 rounded-lg mb-6" role="alert">
                <strong>Whoops! Ada yang salah:</strong>
                <ul class="mt-2 list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/tambah-buku-handler" method="POST" class="space-y-6">
            @csrf 
            <input type="hidden" name="username" value="{{ request('username') }}">
            <div>
                <label for="judul" class="block text-sm font-medium text-gray-300">Judul Buku</label>
                <input 
                    type="text" 
                    name="judul" 
                    id="judul"
                    class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    placeholder="Contoh: Bumi"
                    value="{{ old('judul') }}" 
                    required
                >
            </div>
            
            <div>
                <label for="penulis" class="block text-sm font-medium text-gray-300">Penulis</label>
                <input 
                    type="text" 
                    name="penulis" 
                    id="penulis"
                    class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    placeholder="Contoh: Tere Liye"
                    value="{{ old('penulis') }}"
                    required
                >
            </div>

            <div>
                <label for="tahun" class="block text-sm font-medium text-gray-300">Tahun Terbit</label>
                <input 
                    type="number" 
                    name="tahun" 
                    id="tahun"
                    class="mt-1 block w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded-md text-white placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500"
                    placeholder="Contoh: 2014"
                    value="{{ old('tahun') }}"
                    min="1800"
                    max="{{ date('Y') }}"
                    required
                >
            </div>
            
            <div class="flex justify-end pt-4 space-x-4">
                 <a href="/pengelolaan?username={{ request('username') }}" 
                    class="py-2 px-4 bg-gray-600 hover:bg-gray-500 text-white font-medium rounded-lg transition-colors">
                    Batal
                 </a>
                 <button 
                    type="submit" 
                    class="py-2 px-4 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors">
                    Simpan Buku
                 </button>
            </div>
        </form>
    </div>
@endsection
