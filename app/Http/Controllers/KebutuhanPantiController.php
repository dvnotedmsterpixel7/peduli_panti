<?php

namespace App\Http\Controllers;
use App\Models\KebutuhanPanti;
use Illuminate\Http\Request;

class KebutuhanPantiController extends Controller
{
    // READ: Menampilkan daftar kebutuhan
    public function index(Request $request)
    {
        $query = KebutuhanPanti::query();

        // Pencarian berdasarkan nama, kategori, dan deskripsi
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('nama_kebutuhan', 'like', "%{$search}%")
                    ->orWhere('kategori', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        // Filter kategori
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        // Filter status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $kebutuhanPantis = $query
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $kategoriList = KebutuhanPanti::select('kategori')
            ->distinct()
            ->orderBy('kategori')
            ->pluck('kategori');

        return view('kebutuhan_panti.index', compact(
            'kebutuhanPantis',
            'kategoriList'
        ));
    }

    // CREATE: Menampilkan formulir tambah
    public function create()
    {
        return view('kebutuhan_panti.create');
    }

    // STORE: Menyimpan kebutuhan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kebutuhan' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'jumlah_dibutuhkan' => 'required|integer|min:1',
            'satuan' => 'required|string|max:30',
            'status' => 'required|in:belum_terpenuhi,sebagian,terpenuhi',
            'deskripsi' => 'nullable|string',
        ]);

        KebutuhanPanti::create($validated);

        return redirect()
            ->route('kebutuhan-panti.index')
            ->with('success', 'Kebutuhan berhasil ditambahkan!');
    }

    // EDIT: Menampilkan formulir edit
    public function edit(KebutuhanPanti $kebutuhanPanti)
    {
        return view('kebutuhan_panti.edit', compact('kebutuhanPanti'));
    }

    // UPDATE: Memperbarui data kebutuhan
    public function update(Request $request, KebutuhanPanti $kebutuhanPanti)
    {
        $validated = $request->validate([
            'nama_kebutuhan' => 'required|string|max:100',
            'kategori' => 'required|string|max:50',
            'jumlah_dibutuhkan' => 'required|integer|min:1',
            'satuan' => 'required|string|max:30',
            'status' => 'required|in:belum_terpenuhi,sebagian,terpenuhi',
            'deskripsi' => 'nullable|string',
        ]);

        $kebutuhanPanti->update($validated);

        return redirect()
            ->route('kebutuhan-panti.index')
            ->with('success', 'Kebutuhan berhasil diperbarui!');
    }

    // DELETE: Menghapus kebutuhan
    public function destroy(KebutuhanPanti $kebutuhanPanti)
    {
        $kebutuhanPanti->delete();

        return redirect()
            ->route('kebutuhan-panti.index')
            ->with('success', 'Kebutuhan berhasil dihapus!');
    }
}
