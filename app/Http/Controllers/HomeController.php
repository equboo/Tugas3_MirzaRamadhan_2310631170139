<?php
// File: app/Http/Controllers/HomeController.php

namespace App\Http\Controllers;

use App\Models\Buku;
// (DIUBAH) Menggunakan Model Movie yang baru
use App\Models\Movie;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Menghitung total data
        $jumlahBuku = Buku::count();
        $jumlahMovie = Movie::count();

        // Mengambil 5 data terbaru
        $bukuTerbaru = Buku::latest()->take(5)->get();
        $movieTerbaru = Movie::latest()->take(5)->get();

        // Mengirim semua data ke view 'home'
        return view('home', compact(
            'jumlahBuku',
            'jumlahMovie',
            'bukuTerbaru',
            'movieTerbaru'
        ));
    }
}
