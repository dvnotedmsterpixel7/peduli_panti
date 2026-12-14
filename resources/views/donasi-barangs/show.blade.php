@extends('layouts.app')

@section('title', 'Detail Donasi Barang - PeduliPanti')
@section('page-title', 'Detail Data Donasi Barang')

@section('content')
<div class="max-w-4xl mx-auto">
    
    {{-- Kartu Detail --}}
    <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
        
        {{-- Header Kartu dengan Badge Kondisi --}}
        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-blue-100">Kode Barang</p>
                    <h2 class="text-2xl font-bold mt-1">{{ $donasiBarang->kode_barang }}</h2>
                </div>
                <div>
                    @if($donasiBarang->kondisi_barang === 'Baik')
                        <span class="px-4 py-2 text-sm font-semibold bg-green-500 text-white rounded-full shadow">Baik</span>
                    @elseif($donasiBarang->kondisi_barang === 'Rusak_Ringan')
                        <span class="px-4 py-2 text-sm font-semibold bg-yellow-500 text-white rounded-full shadow">Rusak Ringan</span>
                    @else
                        <span class="px-4 py-2 text-sm font-semibold bg-red-500 text-white rounded-full shadow">Rusak Berat</span>
                    @endif
                </div>
            </div>
        </div>

        {{-- Isi Detail --}}
        <div class="p-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                
                {{-- Nama Barang --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Nama Barang</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $donasiBarang->nama_barang }}</p>
                </div>

                {{-- Kategori --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Kategori</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $donasiBarang->kategori_barang }}</p>
                </div>

                {{-- Jumlah --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Jumlah Barang</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $donasiBarang->jumlah_barang }} unit</p>
                </div>

                {{-- Tanggal Donasi --}}
                <div>
                    <p class="text-sm font-medium text-gray-500">Tanggal Donasi</p>
                    <p class="text-lg font-semibold text-gray-900 mt-1">{{ $donasiBarang->tanggal_donasi->format('d F Y') }}</p>
                </div>

                {{-- Deskripsi (Full Width) --}}
                <div class="md:col-span-2">
                    <p class="text-sm font-medium text-gray-500 mb-2">Deskripsi</p>
                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <p class="text-gray-700">
                            {{ $donasiBarang->deskripsi_barang ?? 'Tidak ada deskripsi.' }}
                        </p>
                    </div>
                </div>

                {{-- Timestamps (Info Tambahan) --}}
                <div class="md:col-span-2 pt-4 border-t border-gray-200">
                    <div class="flex flex-wrap gap-6 text-sm text-gray-500">
                        <div>
                            <span class="font-medium">Dibuat:</span> 
                            {{ $donasiBarang->created_at->format('d M Y, H:i') }} WIB
                        </div>
                        <div>
                            <span class="font-medium">Terakhir diubah:</span> 
                            {{ $donasiBarang->updated_at->format('d M Y, H:i') }} WIB
                        </div>
                    </div>
                </div>

            </div>
        </div>

        {{-- Footer dengan Tombol Aksi --}}
        <div class="bg-gray-50 px-8 py-4 border-t border-gray-200 flex flex-wrap gap-3">
            <a href="{{ route('donasi-barangs.index') }}" class="inline-flex items-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                Kembali ke Daftar
            </a>
        </div>
    </div>
</div>
@endsection