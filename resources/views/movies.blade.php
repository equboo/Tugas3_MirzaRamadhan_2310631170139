@extends('app')

@section('background')
    <div class="bg-image-container" style="background-image: url('{{ asset('images/KH 3.jpg') }}')"></div>
@endsection

@section('content')
<div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-8 rounded-xl shadow-lg">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-white">Daftar Film</h1>
        {{-- Tombol diubah menjadi ungu dan link ke /movies/create --}}
        <a href="/movies/create"
        class="mt-4 md:mt-0 bg-purple-500 hover:bg-purple-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300 shadow-md shadow-purple-500/20 hover:shadow-lg hover:shadow-purple-500/40">
            + Tambah Film
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="border-b border-slate-700">
                    {{-- Header tabel disesuaikan untuk film --}}
                    <th class="py-3 px-4 text-left uppercase font-semibold text-sm text-slate-400 tracking-wider">Judul</th>
                    <th class="py-3 px-4 text-left uppercase font-semibold text-sm text-slate-400 tracking-wider">Sutradara</th>
                    <th class="py-3 px-4 text-left uppercase font-semibold text-sm text-slate-400 tracking-wider">Genre</th>
                    <th class="py-3 px-4 text-center uppercase font-semibold text-sm text-slate-400 tracking-wider">Tahun Rilis</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                {{-- Variabel dan properti disesuaikan untuk film --}}
                @forelse ($movies as $movie)
                    <tr class="hover:bg-slate-700/50 border-b border-slate-800 transition-colors duration-200">
                        <td class="py-3 px-4 font-medium text-white">{{ $movie->judul }}</td>
                        <td class="py-3 px-4">{{ $movie->sutradara }}</td>
                        <td class="py-3 px-4">{{ $movie->genre }}</td>
                        <td class="py-3 px-4 text-center">{{ $movie->tahun_rilis }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-slate-400">Belum ada data film.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

