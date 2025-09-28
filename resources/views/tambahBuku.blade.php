@extends('app')

@section('background')
    <div class="bg-image-container" style="background-image: url('{{ asset('images/KH 3.jpg') }}')"></div>
@endsection

@section('content')
<div class="max-w-lg mx-auto bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-8 rounded-xl shadow-lg">
    <h1 class="text-2xl font-bold mb-6 text-center text-white">Tambah Buku Baru</h1>

    <form action="/buku" method="POST" class="space-y-6">
        @csrf
        <div>
            <label for="judul" class="block text-slate-400 text-sm font-bold mb-2">
                Judul Buku:
            </label>
            <input type="text" name="judul" id="judul" required placeholder="Contoh: Laskar Pelangi"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <label for="pengarang" class="block text-slate-400 text-sm font-bold mb-2">
                Pengarang:
            </label>
            <input type="text" name="pengarang" id="pengarang" required placeholder="Contoh: Andrea Hirata"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <label for="penerbit" class="block text-slate-400 text-sm font-bold mb-2">
                Penerbit:
            </label>
            <input type="text" name="penerbit" id="penerbit" required placeholder="Contoh: Bentang Pustaka"
                class="bg-slate-900/50 border border-slate-600 rounded-lg w-full py-2 px-3 text-white leading-tight focus:outline-none focus:ring-2 focus:ring-sky-500 focus:border-sky-500 transition-all placeholder:text-slate-500">
        </div>

        <div>
            <button type="submit"
                    class="w-full bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-4 rounded-lg focus:outline-none focus:shadow-outline transition-colors duration-300 shadow-md shadow-blue-500/20 hover:shadow-lg hover:shadow-blue-500/40">
                Simpan Buku
            </button>
        </div>
    </form>
</div>
@endsection
