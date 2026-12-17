
@extends('layouts.kebutuhan')

@section('title', 'Tambah Kebutuhan Panti')

@section('content')

<!-- Header Halaman -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-orange-400">
        Tambah Kebutuhan Panti
    </h1>

    <p class="text-gray-400 mt-2">
        Masukkan informasi kebutuhan baru yang diperlukan oleh panti.
    </p>
</div>

<!-- Form Tambah -->
<div class="max-w-4xl mx-auto bg-white border border-slate-300
            rounded-xl shadow-lg overflow-hidden">

    <!-- Header Form -->
    <div class="bg-slate-50 px-6 py-5 border-b border-slate-300">
        <h2 class="text-xl font-semibold text-blue-900">
            Formulir Kebutuhan
        </h2>

        <p class="text-gray-400 text-sm mt-1">
            Lengkapi seluruh informasi yang dibutuhkan.
        </p>
    </div>

    <form action="{{ route('kebutuhan-panti.store') }}"
          method="POST"
          class="p-6">

        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Nama Kebutuhan -->
            <div class="md:col-span-2">
                <label for="nama_kebutuhan"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Nama Kebutuhan
                </label>

                <input
                    type="text"
                    name="nama_kebutuhan"
                    id="nama_kebutuhan"
                    value="{{ old('nama_kebutuhan') }}"
                    placeholder="Contoh: Beras, perlengkapan sekolah"
                    maxlength="100"
                    required
                    class="w-full bg-slate-50 border border-slate-300
                           text-black rounded-lg px-4 py-3
                           placeholder-gray-500
                           focus:outline-none focus:ring-2
                           focus:ring-blue-500
                           @error('nama_kebutuhan')
                               border-red-500
                           @enderror"
                >

                @error('nama_kebutuhan')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Kategori -->
            <div>
                <label for="kategori"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Kategori
                </label>

                <input
                    type="text"
                    name="kategori"
                    id="kategori"
                    value="{{ old('kategori') }}"
                    placeholder="Contoh: Makanan"
                    maxlength="50"
                    required
                    class="w-full bg-slate-50 border border-slate-300
                           text-black rounded-lg px-4 py-3
                           placeholder-gray-500
                           focus:outline-none focus:ring-2
                           focus:ring-blue-500"
                >

                @error('kategori')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Satuan -->
            <div>
                <label for="satuan"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Satuan
                </label>

                <input
                    type="text"
                    name="satuan"
                    id="satuan"
                    value="{{ old('satuan') }}"
                    placeholder="Contoh: Kg, pcs, liter"
                    maxlength="30"
                    required
                    class="w-full bg-slate-50 border border-slate-300
                           text-black rounded-lg px-4 py-3
                           placeholder-gray-500
                           focus:outline-none focus:ring-2
                           focus:ring-blue-500"
                >

                @error('satuan')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Jumlah -->
            <div>
                <label for="jumlah_dibutuhkan"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Jumlah Dibutuhkan
                </label>

                <input
                    type="number"
                    name="jumlah_dibutuhkan"
                    id="jumlah_dibutuhkan"
                    value="{{ old('jumlah_dibutuhkan') }}"
                    placeholder="Masukkan jumlah"
                    min="1"
                    required
                    class="w-full bg-slate-50 border border-slate-300
                           text-black rounded-lg px-4 py-3
                           placeholder-gray-500
                           focus:outline-none focus:ring-2
                           focus:ring-blue-500"
                >

                @error('jumlah_dibutuhkan')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Status -->
            <div>
                <label for="status"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Status Pemenuhan
                </label>

                <select
                    name="status"
                    id="status"
                    required
                    class="w-full bg-slate-50 border border-slate-300
                           text-gray-500 rounded-lg px-4 py-3
                           focus:outline-none focus:ring-2
                           focus:ring-blue-500">

                    <option value="belum_terpenuhi"
                        @selected(old('status', 'belum_terpenuhi') == 'belum_terpenuhi')>
                        Belum Terpenuhi
                    </option>

                    <option value="sebagian"
                        @selected(old('status') == 'sebagian')>
                        Sebagian
                    </option>

                    <option value="terpenuhi"
                        @selected(old('status') == 'terpenuhi')>
                        Terpenuhi
                    </option>

                </select>

                @error('status')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Deskripsi -->
            <div class="md:col-span-2">
                <label for="deskripsi"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Deskripsi
                    <span class="text-blue-700">(Opsional)</span>
                </label>

                <textarea
                    name="deskripsi"
                    id="deskripsi"
                    rows="4"
                    placeholder="Tambahkan keterangan mengenai kebutuhan..."
                    class="w-full bg-slate-50 border border-slate-300
                           text-black rounded-lg px-4 py-3
                           placeholder-gray-500
                           focus:outline-none focus:ring-2
                           focus:ring-blue-500"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <p class="text-red-400 text-sm mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        </div>

        <!-- Tombol -->
        <div class="flex flex-col sm:flex-row
                    justify-end gap-3 mt-8 pt-6
                    border-t border-slate-300">

            <a href="{{ route('kebutuhan-panti.index') }}"
               class="text-center bg-gray-700 hover:bg-gray-600
                      text-white font-semibold px-5 py-3
                      rounded-lg transition">
                Kembali
            </a>

            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700
                       text-white font-semibold px-6 py-3
                       rounded-lg shadow transition">

                Simpan Kebutuhan
            </button>

        </div>

    </form>

</div>

@endsection
