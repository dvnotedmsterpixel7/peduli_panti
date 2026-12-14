@extends('layouts.app')

@section('title', 'Edit Donasi Barang - PeduliPanti')
@section('page-title', 'Edit Data Donasi Barang')

@section('content')
<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-sm border border-gray-200">
    
    {{-- Form mengarah ke route update dengan method PUT --}}
    <form action="{{ route('donasi-barangs.update', $donasiBarang->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- PENTING: Memberitahu Laravel ini adalah request PUT --}}

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            {{-- Kode Barang --}}
            <div class="md:col-span-2">
                <label for="kode_barang" class="block text-sm font-medium text-gray-700 mb-1">Kode Barang <span class="text-red-500">*</span></label>
                <input type="text" name="kode_barang" id="kode_barang" 
                    value="{{ old('kode_barang', $donasiBarang->kode_barang) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('kode_barang') border-red-500 @enderror">
                @error('kode_barang')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Nama Barang --}}
            <div class="md:col-span-2">
                <label for="nama_barang" class="block text-sm font-medium text-gray-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                <input type="text" name="nama_barang" id="nama_barang" 
                    value="{{ old('nama_barang', $donasiBarang->nama_barang) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('nama_barang') border-red-500 @enderror">
                @error('nama_barang')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kategori Barang --}}
            <div>
                <label for="kategori_barang" class="block text-sm font-medium text-gray-700 mb-1">Kategori <span class="text-red-500">*</span></label>
                <input type="text" name="kategori_barang" id="kategori_barang" 
                    value="{{ old('kategori_barang', $donasiBarang->kategori_barang) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('kategori_barang') border-red-500 @enderror">
                @error('kategori_barang')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Jumlah Barang --}}
            <div>
                <label for="jumlah_barang" class="block text-sm font-medium text-gray-700 mb-1">Jumlah <span class="text-red-500">*</span></label>
                <input type="number" name="jumlah_barang" id="jumlah_barang" 
                    value="{{ old('jumlah_barang', $donasiBarang->jumlah_barang) }}" min="1"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('jumlah_barang') border-red-500 @enderror">
                @error('jumlah_barang')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Kondisi Barang --}}
            <div>
                <label for="kondisi_barang" class="block text-sm font-medium text-gray-700 mb-1">Kondisi <span class="text-red-500">*</span></label>
                <select name="kondisi_barang" id="kondisi_barang" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('kondisi_barang') border-red-500 @enderror">
                    <option value="">Pilih Kondisi</option>
                    <option value="Baik" {{ old('kondisi_barang', $donasiBarang->kondisi_barang) == 'Baik' ? 'selected' : '' }}>Baik</option>
                    <option value="Rusak_Ringan" {{ old('kondisi_barang', $donasiBarang->kondisi_barang) == 'Rusak_Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="Rusak_Berat" {{ old('kondisi_barang', $donasiBarang->kondisi_barang) == 'Rusak_Berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
                @error('kondisi_barang')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Tanggal Donasi --}}
            <div>
                <label for="tanggal_donasi" class="block text-sm font-medium text-gray-700 mb-1">Tanggal Donasi <span class="text-red-500">*</span></label>
                <input type="date" name="tanggal_donasi" id="tanggal_donasi" 
                    value="{{ old('tanggal_donasi', $donasiBarang->tanggal_donasi->format('Y-m-d')) }}" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('tanggal_donasi') border-red-500 @enderror">
                @error('tanggal_donasi')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Deskripsi Barang --}}
            <div class="md:col-span-2">
                <label for="deskripsi_barang" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (Opsional)</label>
                <textarea name="deskripsi_barang" id="deskripsi_barang" rows="3" 
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none @error('deskripsi_barang') border-red-500 @enderror">{{ old('deskripsi_barang', $donasiBarang->deskripsi_barang) }}</textarea>
                @error('deskripsi_barang')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

        </div>

        {{-- Tombol Aksi --}}
        <div class="mt-8 flex gap-3">
            <button type="submit" class="px-6 py-2.5 bg-orange-500 hover:bg-orange-600 text-white font-medium rounded-lg transition shadow-sm">
                Update Data
            </button>
            <a href="{{ route('donasi-barangs.index') }}" class="px-6 py-2.5 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium rounded-lg transition">
                Batal
            </a>
        </div>
    </form>
</div>
@endsection