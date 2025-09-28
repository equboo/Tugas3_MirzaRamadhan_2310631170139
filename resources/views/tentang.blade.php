@extends('app')

@section('background')
    <div class="bg-image-container" style="background-image: url('{{ asset('images/FF XV.jpg') }}')"></div>
@endsection

@section('content')
    <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-8 rounded-xl shadow-lg">
        <h1 class="text-3xl font-bold text-white mb-6 border-b border-slate-700 pb-4">Tentang Aplikasi Ini</h1>

        <p class="text-slate-300 mb-6">Web ini dibuat untuk membuat create & add buat tugas Praktikum 3 Framework.</p>

        <h2 class="text-2xl font-semibold text-sky-400 mb-3">Fitur Utama</h2>
        <ul class="list-disc list-inside space-y-2 mb-6 text-slate-300">
            <li>Manajemen Data Buku: Menambah dan melihat daftar buku.</li>
            <li>Manajemen Data Movies: Menambah dan melihat daftar Movie.</li>
            <li>Dashboard Sederhana: Menampilkan ringkasan jumlah data buku dan Movie.</li>
        </ul>

        <h2 class="text-2xl font-semibold text-sky-400 mb-3">Teknologi yang Digunakan</h2>
        <ul class="list-disc list-inside space-y-2 text-slate-300">
            <li><span class="font-bold">Backend:</span> Laravel</li>
            <li><span class="font-bold">Frontend:</span> Tailwind CSS</li>
            <li><span class="font-bold">Database:</span> MySQL</li>
        </ul>
    </div>
@endsection
