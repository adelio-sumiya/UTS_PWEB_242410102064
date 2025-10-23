<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PageController extends Controller
{
    public function showLogin()
    {
        return view('login');
    }
    
    public function showDashboard()
    {
        $stats = [
            'total_buku' => 128,
            'total_anggota' => 45,
            'buku_dipinjam' => 15,
        ];
        $aktivitas_terbaru = [
            ['waktu' => '10 menit lalu', 'info' => 'Anton (Anggota) meminjam buku "Bumi".'],
            ['waktu' => '1 jam lalu', 'info' => 'Buku "Filosofi Teras" telah dikembalikan.'],
            ['waktu' => '3 jam lalu', 'info' => 'Siti (Anggota) baru saja mendaftar.'],
            ['waktu' => '1 hari lalu', 'info' => 'Buku "Laskar Pelangi" ditambahkan ke inventaris.'],
        ];
        return view('dashboard', [
            'stats' => $stats,
            'aktivitas' => $aktivitas_terbaru
        ]);
    }

    public function showProfile()
    {
        return view('profile');
    }

    public function showPengelolaan()
    {
        $static_buku = [
            ['judul' => 'Bumi', 'penulis' => 'Tere Liye', 'tahun' => 2014],
            ['judul' => 'Laskar Pelangi', 'penulis' => 'Andrea Hirata', 'tahun' => 2005],
            ['judul' => 'Filosofi Teras', 'penulis' => 'Henry Manampiring', 'tahun' => 2018]
        ];


        $buku_tambahan = Session::get('buku_tambahan', []);
        $data_buku = array_merge(array_reverse($buku_tambahan), $static_buku);

        return view('pengelolaan', [
            'daftar_buku' => $data_buku
        ]);
    }

    public function handleLogin(Request $request)
    {
        $username = $request->input('username');
        return redirect('/dashboard?username=' . $username);
    }

    public function showTambahForm()
    {
        return view('tambah-buku');
    }

    public function handleTambahBuku(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|min:3',
            'penulis' => 'required|string|min:3',
            'tahun' => 'required|integer|min:1800|max:' . date('Y'),
        ]);

        $buku_baru = [
            'judul' => $request->input('judul'),
            'penulis' => $request->input('penulis'),
            'tahun' => $request->input('tahun'),
        ];

        Session::push('buku_tambahan', $buku_baru);

        $username = $request->input('username');
        return redirect('/pengelolaan?username=' . $username);
    }
}
