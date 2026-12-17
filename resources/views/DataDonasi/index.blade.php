
@extends('layouts.app')

@section('title', 'Data Donasi Uang')

@section('page-title', 'Data Donasi Uang')

@section('content')

<!-- Header Halaman -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-blue-900">
        Data <span class="text-orange-400">Donasi Uang</span>
    </h1>

    <p class="text-slate-500 mt-2">
        Terima kasih atas kepedulian Anda dalam berbagi
        untuk mereka yang membutuhkan.
    </p>
</div>


<!-- Ringkasan Donasi -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">

    <!-- Total Donasi -->
    <div class="bg-white border border-slate-200
                rounded-xl p-6 shadow-sm flex items-center gap-5">

        <div class="w-16 h-16 rounded-full bg-blue-100
                    text-blue-700 flex items-center
                    justify-center text-2xl font-bold shrink-0">
            Rp
        </div>

        <div class="min-w-0">
            <p class="text-slate-500 text-sm">
                Total Donasi
            </p>

            <h2 class="text-2xl font-bold text-blue-900 mt-1 break-words">
                Rp {{ number_format($totalDonasi, 0, ',', '.') }}
            </h2>
        </div>

    </div>


    <!-- Jumlah Transaksi -->
    <div class="bg-white border border-slate-200
                rounded-xl p-6 shadow-sm flex items-center gap-5">

        <div class="w-16 h-16 rounded-full bg-orange-100
                    text-orange-500 flex items-center
                    justify-center text-2xl font-bold shrink-0">
            #
        </div>

        <div class="min-w-0">
            <p class="text-slate-500 text-sm">
                Jumlah Transaksi
            </p>

            <h2 class="text-2xl font-bold text-orange-500 mt-1">
                {{ $jumlahTransaksi }} Donasi
            </h2>
        </div>

    </div>


    <!-- Metode Terbanyak -->
    <div class="bg-white border border-slate-200
                rounded-xl p-6 shadow-sm flex items-center gap-5">

        <div class="w-16 h-16 rounded-full bg-blue-100
                    text-blue-700 flex items-center
                    justify-center text-2xl font-bold shrink-0">
            <span>✓</span>
        </div>

        <div class="min-w-0">
            <p class="text-slate-500 text-sm">
                Metode Terbanyak
            </p>

            <h2 class="text-2xl font-bold text-blue-900 mt-1 break-words">
                {{ $metodeTerbanyak }}
            </h2>
        </div>

    </div>

</div>


<!-- Riwayat Donasi -->
<div class="bg-white border border-slate-200
            rounded-xl shadow-sm overflow-hidden">

    <!-- Header Tabel -->
    <div class="p-6 border-b border-slate-200">

        <h2 class="text-xl font-semibold text-blue-900">
            Riwayat Donasi Uang
        </h2>

        <p class="text-slate-500 text-sm mt-1">
            Berikut merupakan daftar transaksi donasi uang yang telah tercatat.
        </p>

    </div>


    <!-- Tabel -->
    <div class="overflow-x-auto">

        <table class="w-full text-left">

            <thead class="bg-blue-50 text-blue-900 text-sm">

                <tr>
                    <th class="px-6 py-4">No</th>
                    <th class="px-6 py-4">Nominal</th>
                    <th class="px-6 py-4">Tanggal</th>
                    <th class="px-6 py-4">Metode Pembayaran</th>
                </tr>

            </thead>


            <tbody class="divide-y divide-slate-200">

                @forelse ($donasi as $item)

                    <tr class="hover:bg-slate-50 transition">

                        <td class="px-6 py-4 text-slate-500">
                            {{ $loop->iteration }}
                        </td>

                        <td class="px-6 py-4 font-semibold text-blue-900">
                            Rp {{ number_format($item->nominal, 0, ',', '.') }}
                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ $item->donated_at->translatedFormat('d F Y') }}
                        </td>

                        <td class="px-6 py-4 text-slate-700">
                            {{ $item->payment_method }}
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4"
                            class="px-6 py-12 text-center">

                            <p class="text-slate-600 text-lg">
                                Belum ada data donasi.
                            </p>

                            <p class="text-slate-500 text-sm mt-2">
                                Data transaksi donasi uang akan ditampilkan di sini.
                            </p>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection
