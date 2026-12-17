
@extends('layouts.kebutuhan')

@section('title', 'Daftar Kebutuhan Panti')

@section('content')

<!-- Header Halaman -->
<div class="flex flex-col md:flex-row md:items-center
            md:justify-between gap-4 mb-8">

    <div>
        <h1 class="text-3xl font-bold text-orange-400">
            Kebutuhan Panti
        </h1>

        <p class="text-slate-500 mt-2">
            Kelola seluruh kebutuhan panti dengan mudah.
        </p>
    </div>

    <a href="{{ route('kebutuhan-panti.create') }}"
       class="inline-flex items-center justify-center
              bg-blue-600 hover:bg-blue-700
              text-white font-semibold px-5 py-3
              rounded-lg shadow-lg transition">

        + Tambah Kebutuhan
    </a>

</div>


<!-- Statistik -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <!-- Total Kebutuhan -->
    <div class="bg-white border border-slate-300
                rounded-xl p-6 shadow-lg">

        <p class="text-blue-900 text-sm">
            Total Kebutuhan
        </p>

        <h2 class="text-3xl font-bold text-orange-400 mt-2">
            {{ $kebutuhanPantis->total() }}
        </h2>

        <p class="text-slate-500 text-sm mt-2">
            Seluruh data kebutuhan
        </p>

    </div>

    <!-- Halaman Aktif -->
    <div class="bg-white border border-slate-300
                rounded-xl p-6 shadow-lg">

        <p class="text-blue-900 text-sm">
            Halaman Aktif
        </p>

        <h2 class="text-3xl font-bold text-blue-900 mt-2">
            {{ $kebutuhanPantis->currentPage() }}
        </h2>

        <p class="text-slate-500 text-sm mt-2">
            Dari {{ $kebutuhanPantis->lastPage() }} halaman
        </p>

    </div>

    <!-- Data Ditampilkan -->
    <div class="bg-white border border-slate-300
                rounded-xl p-6 shadow-lg">

        <p class="text-blue-900 text-sm">
            Data Ditampilkan
        </p>

        <h2 class="text-3xl font-bold text-blue-600 mt-2">
            {{ $kebutuhanPantis->count() }}
        </h2>

        <p class="text-slate-500 text-sm mt-2">
            Maksimal 10 data per halaman
        </p>

    </div>

</div>


<!-- Pencarian dan Filter -->
<div class="bg-white border border-slate-300
            rounded-xl p-6 mb-8 shadow-lg">

    <h2 class="text-lg font-semibold text-orange-400 mb-5">
        Cari dan Filter Data
    </h2>

    <form action="{{ route('kebutuhan-panti.index') }}"
          method="GET">

        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

            <!-- Pencarian -->
            <div>
                <label for="search"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Pencarian
                </label>

                <input
                    type="text"
                    name="search"
                    id="search"
                    value="{{ request('search') }}"
                    placeholder="Cari kebutuhan..."
                    class="w-full bg-slate-50 border border-slate-300
                           text-slate-800 rounded-lg px-4 py-3
                           placeholder-slate-400
                           focus:ring-2 focus:ring-blue-500
                           focus:outline-none"
                >
            </div>

            <!-- Filter Kategori -->
            <div>
                <label for="kategori"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Kategori
                </label>

                <select
                    name="kategori"
                    id="kategori"
                    class="w-full bg-slate-50 border border-slate-300
                           text-slate-800 rounded-lg px-4 py-3
                           focus:ring-2 focus:ring-blue-500
                           focus:outline-none">

                    <option value="">Semua Kategori</option>

                    @foreach ($kategoriList as $kategori)
                        <option
                            value="{{ $kategori }}"
                            @selected(request('kategori') == $kategori)>
                            {{ $kategori }}
                        </option>
                    @endforeach

                </select>
            </div>

            <!-- Filter Status -->
            <div>
                <label for="status"
                       class="block text-sm font-medium text-blue-900 mb-2">
                    Status
                </label>

                <select
                    name="status"
                    id="status"
                    class="w-full bg-slate-50 border border-slate-300
                           text-slate-800 rounded-lg px-4 py-3
                           focus:ring-2 focus:ring-blue-500
                           focus:outline-none">

                    <option value="">Semua Status</option>

                    <option value="belum_terpenuhi"
                        @selected(request('status') == 'belum_terpenuhi')>
                        Belum Terpenuhi
                    </option>

                    <option value="sebagian"
                        @selected(request('status') == 'sebagian')>
                        Sebagian
                    </option>

                    <option value="terpenuhi"
                        @selected(request('status') == 'terpenuhi')>
                        Terpenuhi
                    </option>

                </select>
            </div>

            <!-- Tombol Filter -->
            <div class="flex items-end gap-2">

                <button
                    type="submit"
                    class="flex-1 bg-blue-600 hover:bg-blue-700
                           text-white font-semibold px-4 py-3
                           rounded-lg transition">

                    Cari
                </button>

                <a href="{{ route('kebutuhan-panti.index') }}"
                   class="bg-slate-100 hover:bg-slate-200
                          border border-slate-300
                          text-slate-700 font-semibold
                          px-4 py-3 rounded-lg transition">

                    Reset
                </a>

            </div>

        </div>

    </form>

</div>


<!-- Tabel Data -->
<div class="bg-white border border-slate-300
            rounded-xl shadow-lg overflow-hidden">

    <div class="p-6 border-b border-slate-300">

        <h2 class="text-xl font-semibold text-orange-400">
            Daftar Kebutuhan
        </h2>

        <p class="text-slate-500 text-sm mt-1">
            Berikut data kebutuhan yang tersedia.
        </p>

    </div>

    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-blue-50 text-blue-900 text-sm">

                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nama Kebutuhan</th>
                    <th class="px-6 py-4">Kategori</th>
                    <th class="px-6 py-4">Jumlah</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>

            </thead>

            <tbody class="divide-y divide-slate-200">

                @forelse ($kebutuhanPantis as $kebutuhan)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-4 text-slate-500">
                            {{ $kebutuhanPantis->firstItem() + $loop->index }}
                        </td>

                        <td class="px-6 py-4">

                            <p class="font-semibold text-blue-900">
                                {{ $kebutuhan->nama_kebutuhan }}
                            </p>

                            <p class="text-slate-500 text-sm mt-1">
                                {{ $kebutuhan->deskripsi ?: 'Tidak ada deskripsi' }}
                            </p>

                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ $kebutuhan->kategori }}
                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ number_format($kebutuhan->jumlah_dibutuhkan, 0, ',', '.') }}
                            {{ $kebutuhan->satuan }}
                        </td>

                        <td class="px-6 py-4">

                            @if ($kebutuhan->status == 'terpenuhi')

                                <span class="bg-green-100 text-green-700
                                             border border-green-200
                                             px-3 py-1 rounded-full text-xs font-medium">
                                    Terpenuhi
                                </span>

                            @elseif ($kebutuhan->status == 'sebagian')

                                <span class="bg-yellow-100 text-yellow-700
                                             border border-yellow-200
                                             px-3 py-1 rounded-full text-xs font-medium">
                                    Sebagian
                                </span>

                            @else

                                <span class="bg-red-100 text-red-700
                                             border border-red-200
                                             px-3 py-1 rounded-full text-xs font-medium">
                                    Belum Terpenuhi
                                </span>

                            @endif

                        </td>

                        <td class="px-6 py-4">

                            <div class="flex items-center
                                        justify-center gap-2">

                                <!-- Edit -->
                                <a
                                    href="{{ route('kebutuhan-panti.edit', $kebutuhan->id) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600
                                           text-white px-3 py-2 rounded-lg
                                           text-sm transition">

                                    Edit
                                </a>

                                <!-- Hapus -->
                                <form
                                    action="{{ route('kebutuhan-panti.destroy', $kebutuhan->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus kebutuhan ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="bg-red-600 hover:bg-red-700
                                               text-white px-3 py-2 rounded-lg
                                               text-sm transition">

                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="6"
                            class="px-6 py-12 text-center">

                            <p class="text-slate-600 text-lg">
                                Belum ada data kebutuhan.
                            </p>

                            <p class="text-slate-500 text-sm mt-2">
                                Silakan tambahkan kebutuhan panti terlebih dahulu.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>


    <!-- Pagination -->
    <div class="p-6 border-t border-slate-300">

        {{ $kebutuhanPantis->links() }}

    </div>

</div>

@endsection
