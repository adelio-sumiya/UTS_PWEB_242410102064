@extends('layouts.app')

@section('title', 'Pengelolaan Buku')

@section('content')
    <div class="mb-6">
        <h1 class="text-4xl font-bold text-white">Daftar Inventaris Buku</h1>
    </div>
        <div class="mb-6 flex justify-between items-center">
        <div>
            <p class="text-gray-400 mt-1">Total ada {{ count($daftar_buku) }} buku di inventaris.</p>
        </div>
        
        <a href="/tambah-buku?username={{ request('username') }}" 
           class="py-2 px-5 bg-red-600 hover:bg-red-700 text-white font-medium rounded-lg transition-colors shadow-lg">
           + Tambah Buku
        </a>
    </div>
    
    <div class="flex flex-col">
        <div class="-my-2 overflow-x-auto sm:-mx-6 lg:-mx-8">
            <div class="py-2 align-middle inline-block min-w-full sm:px-6 lg:px-8">
                <div class="shadow overflow-hidden border-b border-gray-700 rounded-lg">
                    
                    <table class="min-w-full divide-y divide-gray-700">
                        <thead class="bg-gray-800">
                            <tr>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                                    Judul Buku
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                                    Penulis
                                </th>
                                <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-300 uppercase tracking-wider">
                                    Tahun Terbit
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-gray-800 divide-y divide-gray-700">
                            
                            @foreach ($daftar_buku as $buku)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm font-medium text-red-400">{{ $buku['judul'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="text-sm text-gray-300">{{ $buku['penulis'] }}</div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-900 text-green-200">
                                            {{ $buku['tahun'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach

                            @if (empty($daftar_buku))
                                <tr>
                                    <td colspan="3" class="px-6 py-4 whitespace-nowrap text-center text-gray-400">
                                        Belum ada data buku.
                                    </td>
                                </tr>
                            @endif

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
@endsection
