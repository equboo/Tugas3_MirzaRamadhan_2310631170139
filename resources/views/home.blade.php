@extends('app')

@section('background')
    <div class="bg-image-container" style="background-image: url('{{ asset('images/FF XV.jpg') }}')"></div>
@endsection

@section('content')
    <h1 class="text-4xl font-bold text-white mb-8">Selamat Datang</h1>

    {{-- Bagian Statistik --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        {{-- Card Jumlah Buku --}}
        <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-lg shadow-lg border border-slate-700 hover:border-cyan-400 transition-all duration-300 flex items-center">
            <div class="bg-blue-500/20 text-blue-300 rounded-full h-16 w-16 flex items-center justify-center text-3xl mr-4 border border-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v11.494m-9-5.747h18" /></svg>
            </div>
            <div>
                <p class="text-slate-400 text-lg">Total Buku</p>
                <p class="text-3xl font-bold text-white count-up" data-target="{{ $jumlahBuku }}">0</p>
            </div>
        </div>

        {{-- Card Jumlah Film --}}
        <div class="bg-slate-800/50 backdrop-blur-sm p-6 rounded-lg shadow-lg border border-slate-700 hover:border-purple-400 transition-all duration-300 flex items-center">
            <div class="bg-purple-500/20 text-purple-300 rounded-full h-16 w-16 flex items-center justify-center text-3xl mr-4 border border-purple-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 4v16M17 4v16M3 8h4m10 0h4M3 12h18M3 16h4m10 0h4M4 20h16a1 1 0 001-1V5a1 1 0 00-1-1H4a1 1 0 00-1 1v14a1 1 0 001 1z" /></svg>
            </div>
            <div>
                <p class="text-slate-400 text-lg">Total Film</p>
                <p class="text-3xl font-bold text-white count-up" data-target="{{ $jumlahMovie }}">0</p>
            </div>
        </div>
    </div>

    {{-- Data Terbaru --}}
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-semibold mb-4 text-white">Buku Terbaru</h2>
            <ul class="space-y-3">
                @forelse ($bukuTerbaru as $buku)
                    <li class="border-b border-slate-700 pb-2">
                        <p class="font-semibold text-lg text-sky-400">{{ $buku->judul }}</p>
                        <p class="text-sm text-slate-400">oleh {{ $buku->pengarang }} ({{ $buku->penerbit }})</p>
                    </li>
                @empty
                    <li class="text-slate-400">Belum ada data buku.</li>
                @endforelse
            </ul>
        </div>

        <div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-6 rounded-lg shadow-lg">
            <h2 class="text-2xl font-semibold mb-4 text-white">Film Terbaru</h2>
            <ul class="space-y-3">
                @forelse ($movieTerbaru as $movie)
                    <li class="border-b border-slate-700 pb-2">
                        <p class="font-semibold text-lg text-purple-400">{{ $movie->judul }}</p>
                        <p class="text-sm text-slate-400">Sutradara: {{ $movie->sutradara }} ({{ $movie->tahun_rilis }})</p>
                    </li>
                @empty
                    <li class="text-slate-400">Belum ada data film.</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- JavaScript untuk animasi hitung angka --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const counters = document.querySelectorAll('.count-up');
            const speed = 200; // Semakin besar, semakin lambat

            counters.forEach(counter => {
                const animate = () => {
                    const target = +counter.getAttribute('data-target');
                    const count = +counter.innerText;
                    const increment = Math.ceil(target / speed);

                    if (count < target) {
                        counter.innerText = count + increment;
                        setTimeout(animate, 10);
                    } else {
                        counter.innerText = target;
                    }
                };
                animate();
            });
        });
    </script>
@endsection

