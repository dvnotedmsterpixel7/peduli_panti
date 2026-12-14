@extends('layouts.app')

@section('title', 'Tambah Donatur - PeduliPanti')
@section('page-title', 'Tambah Donatur')

@section('content')

<div class="max-w-3xl mx-auto">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800">Tambah Donatur</h2>
        <p class="text-slate-500 mt-1">Masukkan informasi donatur baru.</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">

        <form action="{{ route('donatur.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block font-medium mb-2">Nama Lengkap</label>
                <input type="text" name="nama"
                       value="{{ old('nama') }}"
                       placeholder="Masukkan nama donatur"
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">

                @error('nama')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Email</label>
                <input type="email" name="email"
                       value="{{ old('email') }}"
                       placeholder="contoh@email.com"
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">

                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Nomor HP</label>
                <input type="text" name="no_hp"
                       value="{{ old('no_hp') }}"
                       placeholder="Masukkan nomor HP"
                       class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">

                @error('no_hp')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block font-medium mb-2">Alamat</label>
                <textarea name="alamat" rows="4"
                          placeholder="Masukkan alamat lengkap"
                          class="w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-blue-500 outline-none">{{ old('alamat') }}</textarea>

                @error('alamat')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4">
                <a href="{{ route('donatur.index') }}"
                   class="px-5 py-3 rounded-lg bg-slate-200 hover:bg-slate-300 text-center">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-blue-700 hover:bg-blue-800 text-white">
                    Simpan Donatur
                </button>
            </div>

        </form>
    </div>
</div>

@endsection
