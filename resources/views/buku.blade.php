@extends('app')

@section('background')
    <div class="bg-image-container" style="background-image: url('{{ asset('images/KH 3.jpg') }}')"></div>
@endsection

@section('content')
<div class="bg-slate-800/50 backdrop-blur-sm border border-slate-700 p-8 rounded-xl shadow-lg">
    <div class="flex flex-col md:flex-row justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-white">Daftar Buku</h1>
        <a href="/buku/create"
        class="mt-4 md:mt-0 bg-sky-500 hover:bg-sky-600 text-white font-bold py-2 px-4 rounded-lg transition duration-300 shadow-md shadow-sky-500/20 hover:shadow-lg hover:shadow-sky-500/40">
            + Tambah Buku
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="min-w-full">
            <thead>
                <tr class="border-b border-slate-700">
                    <th class="py-3 px-4 text-left uppercase font-semibold text-sm text-slate-400 tracking-wider">Judul</th>
                    <th class="py-3 px-4 text-left uppercase font-semibold text-sm text-slate-400 tracking-wider">Pengarang</th>
                    <th class="py-3 px-4 text-left uppercase font-semibold text-sm text-slate-400 tracking-wider">Penerbit</th>
                </tr>
            </thead>
            <tbody class="text-gray-300">
                @forelse ($buku as $item)
                    <tr class="hover:bg-slate-700/50 border-b border-slate-800 transition-colors duration-200">
                        <td class="py-3 px-4 font-medium text-white">{{ $item->judul }}</td>
                        <td class="py-3 px-4">{{ $item->pengarang }}</td>
                        <td class="py-3 px-4">{{ $item->penerbit }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-slate-400">Belum ada data buku.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

