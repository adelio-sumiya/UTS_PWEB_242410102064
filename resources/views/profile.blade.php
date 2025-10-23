@extends('layouts.app')

@section('title', 'Profile')

@section('content')
    <div class="mb-6">
        <h1 class="text-4xl font-bold text-white">Profile Pustakawan</h1>
    </div>

    <div class="bg-gray-800 p-6 rounded-lg shadow-lg max-w-lg">
        <div class="space-y-4">
            <div class="text-lg">
                <span class="font-medium text-gray-400 w-24 inline-block">Nama</span>
                : <strong class="font-bold text-red-400">{{ request('username') }}</strong>
            </div>

            <div class="text-lg">
                <span class="font-medium text-gray-400 w-24 inline-block">Posisi</span>
                : <span class="text-gray-100">Pustakawan Utama</span>
            </div>

            <div class="text-lg">
                <span class="font-medium text-gray-400 w-24 inline-block">Email</span>
                : <span class="text-gray-100">{{ request('username') }}@perpusmini.com</span>
            </div>

             <div class="text-lg">
                <span class="font-medium text-gray-400 w-24 inline-block">Status</span>
                : <span class="text-green-400">Aktif</span>
            </div>
        </div>
    </div>
@endsection
