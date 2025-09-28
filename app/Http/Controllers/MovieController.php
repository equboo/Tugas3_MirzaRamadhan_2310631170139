<?php

namespace App\Http\Controllers;

use App\Models\Movie;
use Illuminate\Http\Request;

class MovieController extends Controller
{
    public function index()
    {
        $movies = Movie::all();
        // (DIUBAH) Mengirim data ke view 'movies'
        return view('movies', ['movies' => $movies]);
    }

    public function create()
    {
        return view('tambahMovie');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'sutradara' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'tahun_rilis' => 'required|integer|min:1888',
        ]);

        Movie::create($request->all());

        return redirect('/movies')->with('success', 'Film baru berhasil ditambahkan!');
    }
}

