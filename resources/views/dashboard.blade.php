@extends('layouts.app')

@section('title', 'Dashboard - PeduliPanti')
@section('page-title', 'Dashboard & Donasi Cepat')

@section('content')
<div class="space-y-6">

    @if(session('success'))
        <div class="bg-green-100 border border-green-300 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="bg-red-100 border border-red-300 text-red-800 px-4 py-3 rounded-lg">
            <ul class="list-disc list-inside text-sm">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Ringkasan -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-sm text-slate-500">Total Donasi Uang Terkumpul</p>
            <h3 class="text-3xl font-bold text-blue-700 mt-2">
                Rp {{ number_format($totalDonasiUang, 0, ',', '.') }}
            </h3>
        </div>

        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <p class="text-sm text-slate-500">Total Barang Didonasikan</p>
            <h3 class="text-3xl font-bold text-orange-500 mt-2">
                {{ $totalDonasiBarang }} Unit
            </h3>
        </div>
    </div>

    <!-- Form Donasi Uang & Barang -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Donasi Uang -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Donasi Uang</h3>
            <form action="{{ route('donasi-uang.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium mb-1">Nominal (Rp)</label>
                    <input type="number" name="nominal" min="1000" required
                           value="{{ old('nominal') }}" placeholder="Contoh: 50000"
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Metode Pembayaran</label>
                    <select name="payment_method" required
                            class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                        <option value="">-- Pilih Metode --</option>
                        <option value="Transfer Bank">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                        <option value="E-Wallet">E-Wallet</option>
                        <option value="Tunai">Tunai</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Tanggal Donasi</label>
                    <input type="date" name="donated_at" required value="{{ date('Y-m-d') }}"
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                </div>
                <button type="submit"
                        class="w-full bg-blue-700 hover:bg-blue-800 text-white font-semibold py-2.5 rounded-lg transition">
                    Kirim Donasi Uang
                </button>
            </form>
        </div>

        <!-- Donasi Barang -->
        <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
            <h3 class="text-xl font-bold text-slate-800 mb-4">Donasi Barang</h3>
            <form action="{{ route('donasi-barangs.store') }}" method="POST" class="space-y-4">
                @csrf
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Kode Barang</label>
                        <input type="text" name="kode_barang" required value="BRG-{{ rand(1000,9999) }}"
                               class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kategori</label>
                        <input type="text" name="kategori_barang" required placeholder="Pakaian / Makanan"
                               class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nama Barang</label>
                    <input type="text" name="nama_barang" required placeholder="Contoh: Beras 5 Kg"
                           class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-sm font-medium mb-1">Jumlah</label>
                        <input type="number" name="jumlah_barang" min="1" required value="1"
                               class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Kondisi</label>
                        <select name="kondisi_barang" required
                                class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                            <option value="Baik">Baik</option>
                            <option value="Rusak_Ringan">Rusak Ringan</option>
                            <option value="Rusak_Berat">Rusak Berat</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium mb-1">Tanggal</label>
                        <input type="date" name="tanggal_donasi" required value="{{ date('Y-m-d') }}"
                               class="w-full border border-slate-300 rounded-lg px-4 py-2.5">
                    </div>
                </div>
                <button type="submit"
                        class="w-full bg-orange-500 hover:bg-orange-600 text-white font-semibold py-2.5 rounded-lg transition">
                    Kirim Donasi Barang
                </button>
            </form>
        </div>
    </div>

    <!-- Daftar Kebutuhan -->
    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-bold text-slate-800">Kebutuhan Panti Saat Ini</h3>
            @if (auth()->check() && auth()->user()->role === 'admin')
                <a href="{{ route('kebutuhan-panti.index') }}" class="text-sm text-blue-700 hover:underline">
                    Kelola Kebutuhan &rarr;
                </a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm text-left">
                <thead class="bg-slate-100 text-slate-700">
                    <tr>
                        <th class="px-4 py-3">Kebutuhan</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y">
                    @forelse($kebutuhanList as $item)
                        <tr>
                            <td class="px-4 py-3 font-medium">{{ $item->nama_kebutuhan }}</td>
                            <td class="px-4 py-3">{{ $item->kategori }}</td>
                            <td class="px-4 py-3">{{ $item->jumlah_dibutuhkan }} {{ $item->satuan }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800">
                                    {{ str_replace('_', ' ', ucfirst($item->status)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-4 py-6 text-center text-slate-500">
                                Belum ada data kebutuhan yang mendesak.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection