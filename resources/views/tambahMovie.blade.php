@extends('app')

@section('background')
    <div class="bg-image-container" style="background-image: url('{{ asset('images/KH 3.jpg') }}')"></div>
@endsection

@section('content')
<div class="max-w-lg mx-auto bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-8 rounded-xl shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-center text-white">Tambah Film Baru</h1>

    <form action="/movies" method="POST" class="space-y-6">
        @csrf
        <div>
            <label for="judul" class="block text-slate-400 text-sm font-bold mb-2">
                Judul Film:
            </label>
            <input type="text" name="judul" id="judul" required placeholder="Contoh: Final Fantasy VII: Advent Children"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <label for="sutradara" class="block text-slate-400 text-sm font-bold mb-2">
                Sutradara:
            </label>
            <input type="text" name="sutradara" id="sutradara" required placeholder="Contoh: Tetsuya Nomura"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <label for="genre" class="block text-slate-400 text-sm font-bold mb-2">
                Genre:
            </label>
            <input type="text" name="genre" id="genre" required placeholder="Contoh: Animasi, Aksi, Fantasi"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <label for="tahun_rilis" class="block text-slate-400 text-sm font-bold mb-2">
                Tahun Rilis:
            </label>
            <input type="number" name="tahun_rilis" id="tahun_rilis" required placeholder="Contoh: 2005"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-purple-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <button type="submit"
                    class="w-full bg-purple-500 hover:bg-purple-600 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition-colors duration-300 shadow-md shadow-purple-500/20 hover:shadow-lg hover:shadow-purple-500/40">
                Simpan Film
            </button>
        </div>
    </form>
</div>
@endsection

