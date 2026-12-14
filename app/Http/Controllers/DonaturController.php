<?php

namespace App\Http\Controllers;

use App\Models\Donatur;
use Illuminate\Http\Request;

class DonaturController extends Controller
{
    /* Menampilkan daftar donatur dan pencarian */
    public function index(Request $request)
    {
        $keyword = $request->search;

        $donaturs = Donatur::when($keyword, function ($query) use ($keyword) {
            $query->where(function ($q) use ($keyword) {
                $q->where('nama', 'like', "%{$keyword}%")
                ->orWhere('email', 'like', "%{$keyword}%")
                ->orWhere('no_hp', 'like', "%{$keyword}%");
            });
        })
        ->latest()
        ->paginate(10)
        ->withQueryString();

        return view('donatur.index', compact('donaturs'));
    }

    /* Menampilkan form tambah */
    public function create()
    {
        return view('donatur.create');
    }

    /* Menyimpan data donatur */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        Donatur::create($validated);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil ditambahkan.');
    }

    /* Menampilkan form edit */
    public function edit(Donatur $donatur)
    {
        return view('donatur.edit', compact('donatur'));
    }

    /* Memperbarui data donatur */
    public function update(Request $request, Donatur $donatur)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'no_hp' => 'required|string|max:20',
            'alamat' => 'required|string',
        ]);

        $donatur->update($validated);

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil diperbarui.');
    }

    /* Menghapus data donatur */
    public function destroy(Donatur $donatur)
    {
        $donatur->delete();

        return redirect()->route('donatur.index')
            ->with('success', 'Data donatur berhasil dihapus.');
    }
}
