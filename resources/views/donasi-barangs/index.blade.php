@extends('layouts.app')

@section('title', 'Data Donasi Barang - PeduliPanti')
@section('page-title', 'Data Donasi Barang')

@section('content')
@if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
    
    {{-- 1. Header dan Tombol Tambah --}}
    <div class="flex flex-col md:flex-row justify-between items-center mb-6 gap-4">
        <h3 class="text-lg font-semibold text-gray-800">Daftar Donasi Barang</h3>
        
        {{-- Tombol Tambah (Oranye) --}}
        <a href="{{ route('donasi-barangs.create') }}" class="inline-flex items-center px-4 py-2 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg transition shadow-sm">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
            Tambah Data
        </a>
    </div>

    {{-- 2. Form Pencarian --}}
    <form action="{{ route('donasi-barangs.index') }}" method="GET" class="mb-6">
        <div class="flex gap-2">
            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau kode barang..." 
                class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition">
            <button type="submit" class="px-6 py-2 bg-blue-700 hover:bg-blue-800 text-white font-medium rounded-lg transition">
                Cari
            </button>
            @if($search)
                <a href="{{ route('donasi-barangs.index') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                    Reset
                </a>
            @endif
        </div>
    </form>

    {{-- 3. Tabel Data --}}
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-600">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 border-b border-gray-200">
                <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Kode</th>
                    <th class="px-4 py-3">Nama Barang</th>
                    <th class="px-4 py-3">Kategori</th>
                    <th class="px-4 py-3 text-center">Jumlah</th>
                    <th class="px-4 py-3 text-center">Kondisi</th>
                    <th class="px-4 py-3 text-center">Tanggal</th>
                    <th class="px-4 py-3 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($donasiBarangs as $index => $barang)
                    <tr class="bg-white border-b hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $donasiBarangs->firstItem() + $index }}</td>
                        <td class="px-4 py-3">{{ $barang->kode_barang }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $barang->nama_barang }}</td>
                        <td class="px-4 py-3">{{ $barang->kategori_barang }}</td>
                        <td class="px-4 py-3 text-center">{{ $barang->jumlah_barang }}</td>
                        <td class="px-4 py-3 text-center">
                            {{-- Badge Kondisi --}}
                            @if($barang->kondisi_barang === 'Baik')
                                <span class="px-2 py-1 text-xs font-semibold text-green-700 bg-green-100 rounded-full">Baik</span>
                            @elseif($barang->kondisi_barang === 'Rusak_Ringan')
                                <span class="px-2 py-1 text-xs font-semibold text-yellow-700 bg-yellow-100 rounded-full">Rusak Ringan</span>
                            @else
                                <span class="px-2 py-1 text-xs font-semibold text-red-700 bg-red-100 rounded-full">Rusak Berat</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">{{ \Carbon\Carbon::parse($barang->tanggal_donasi)->format('d M Y') }}</td>
                        <td class="px-4 py-3 text-center">
                            <div class="flex items-center justify-center gap-2">
                                {{-- Tombol Detail --}}
                                <a href="{{ route('donasi-barangs.show', $barang->id) }}" class="text-blue-600 hover:text-blue-800" title="Detail">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                </a>

                                {{-- Tombol Edit & Hapus --}}
                                {{-- TODO: batasi hanya untuk admin setelah login/role dari tim auth selesai --}}
                                    <a href="{{ route('donasi-barangs.edit', $barang->id) }}" class="text-orange-500 hover:text-orange-700" title="Edit">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    
                                    <form action="{{ route('donasi-barangs.destroy', $barang->id) }}" method="POST" class="inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-800" title="Hapus">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                        </button>
                                    </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                            Tidak ada data donasi barang yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- 4. Pagination --}}
    <div class="mt-6">
        {{ $donasiBarangs->appends(['search' => $search])->links() }}
    </div>
</div>
@endsection