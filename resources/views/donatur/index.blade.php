@extends('layouts.app')

@section('title', 'Data Donatur - PeduliPanti')
@section('page-title', 'Data Donatur')

@section('content')

<div class="space-y-6">

    <!-- Judul dan Tombol -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800">Data Donatur</h2>
            <p class="text-slate-500 mt-1">Kelola informasi para donatur panti asuhan.</p>
        </div>

        <a href="{{ route('donatur.create') }}"
           class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-3 rounded-lg font-medium text-center">
            + Tambah Donatur
        </a>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="bg-green-100 text-green-800 px-4 py-3 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Tabel Donatur -->
    <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">

        <div class="p-5 border-b border-slate-200">
            <form action="{{ route('donatur.index') }}" method="GET"
                  class="flex flex-col sm:flex-row gap-3">

                <input type="text" name="search"
                       value="{{ request('search') }}"
                       placeholder="Cari nama, email, atau nomor HP..."
                       class="flex-1 border border-slate-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-blue-500 outline-none">

                <button type="submit"
                        class="bg-blue-700 hover:bg-blue-800 text-white px-5 py-2.5 rounded-lg">
                    Cari
                </button>

                <a href="{{ route('donatur.index') }}"
                   class="bg-slate-200 hover:bg-slate-300 text-slate-700 px-5 py-2.5 rounded-lg text-center">
                    Reset
                </a>
            </form>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-blue-50 text-blue-900">
                    <tr>
                        <th class="px-6 py-4">No.</th>
                        <th class="px-6 py-4">Nama Donatur</th>
                        <th class="px-6 py-4">Email</th>
                        <th class="px-6 py-4">Nomor HP</th>
                        <th class="px-6 py-4">Alamat</th>
                        <th class="px-6 py-4 text-center">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @forelse($donaturs as $donatur)
                        <tr class="hover:bg-slate-50">
                            <td class="px-6 py-4">
                                {{ $donaturs->firstItem() + $loop->index }}
                            </td>
                            <td class="px-6 py-4 font-medium">
                                {{ $donatur->nama }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $donatur->email ?? '-' }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $donatur->no_hp }}
                            </td>
                            <td class="px-6 py-4">
                                {{ $donatur->alamat }}
                            </td>
                            <td class="px-6 py-4">
                                <div class="flex justify-center gap-2">
                                    <a href="{{ route('donatur.edit', $donatur->id) }}"
                                       class="bg-orange-100 text-orange-700 hover:bg-orange-200 px-3 py-2 rounded-lg text-sm">
                                        Edit
                                    </a>

                                    <button type="button"
                                            class="delete-button bg-red-100 text-red-700 hover:bg-red-200 px-3 py-2 rounded-lg text-sm"
                                            data-url="{{ route('donatur.destroy', $donatur->id) }}"
                                            data-nama="{{ $donatur->nama }}">
                                        Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center px-6 py-12 text-slate-500">
                                Belum ada data donatur.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        <div class="p-5 border-t border-slate-200">
            {{ $donaturs->withQueryString()->links() }}
        </div>

    </div>
</div>

<div id="deleteModal"
     class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">

    <div class="bg-white rounded-2xl shadow-xl w-full max-w-md p-6">

        <div class="mx-auto w-14 h-14 rounded-full bg-red-100 flex items-center justify-center mb-4">
            <span class="text-red-600 text-2xl font-bold">!</span>
        </div>

        <h3 class="text-xl font-bold text-center text-slate-800">
            Hapus Data Donatur?
        </h3>

        <p class="text-slate-500 text-center mt-2">
            Yakin ingin menghapus data
            <strong id="deleteDonaturName" class="text-slate-800"></strong>?
        </p>

        <div class="flex gap-3 mt-6">

            <button type="button" id="cancelDelete"
                    class="flex-1 bg-slate-200 hover:bg-slate-300 text-slate-700 py-3 rounded-lg">
                Batal
            </button>

            <form id="deleteForm" method="POST" class="flex-1">
                @csrf
                @method('DELETE')

                <button type="submit"
                        class="w-full bg-red-600 hover:bg-red-700 text-white py-3 rounded-lg">
                    Ya, Hapus
                </button>
            </form>

        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('deleteModal');
    const form = document.getElementById('deleteForm');
    const nama = document.getElementById('deleteDonaturName');
    const cancel = document.getElementById('cancelDelete');

    document.querySelectorAll('.delete-button').forEach(button => {
        button.addEventListener('click', function () {
            form.action = this.dataset.url;
            nama.textContent = this.dataset.nama;

            modal.classList.remove('hidden');
            modal.classList.add('flex');
        });
    });

    cancel.addEventListener('click', function () {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    });
});
</script>

@endsection
