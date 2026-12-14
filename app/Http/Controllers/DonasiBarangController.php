<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonasiBarang;
use Illuminate\Validation\Rule;

class DonasiBarangController extends Controller
{
    public function index(Request $request)
    {
        // 1. Ambil kata kunci pencarian dari input user (jika ada)
        $search = $request->input('search');

        // 2. Ambil data dari database dengan fitur pencarian dan pagination
        $donasiBarangs = DonasiBarang::when($search, function ($query, $search) {
            // Jika ada pencarian, filter berdasarkan nama_barang ATAU kode_barang
            $query->where('nama_barang', 'like', "%{$search}%")
                ->orWhere('kode_barang', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
        ->paginate(10); // Tampilkan 10 data per halaman

        // 3. Kirim data ke view
        return view('donasi-barangs.index', compact('donasiBarangs', 'search'));
    }

    // 2. Menampilkan form untuk membuat data baru (Create)
    public function create()
    {
        // Perhatikan: 'donasi-barang.create'
        return view('donasi-barangs.create');
    }

    // 3. Menyimpan data baru ke database (Store)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_barang' => 'required|string|max:255|unique:donasi_barangs,kode_barang',
            'nama_barang' => 'required|string|max:100',
            'kategori_barang' => 'required|string|max:50',
            'jumlah_barang' => 'required|integer|min:1',
            'kondisi_barang' => 'required|in:Baik,Rusak_Ringan,Rusak_Berat',
            'tanggal_donasi' => 'required|date',
            'deskripsi_barang' => 'nullable|string',
        ], [
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang ini sudah digunakan.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_barang.required' => 'Kategori barang wajib diisi.',
            'jumlah_barang.required' => 'Jumlah barang wajib diisi.',
            'jumlah_barang.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah_barang.min' => 'Jumlah barang minimal 1.',
            'kondisi_barang.required' => 'Kondisi barang wajib dipilih.',
            'tanggal_donasi.required' => 'Tanggal donasi wajib diisi.',
        ]);

        DonasiBarang::create($validated);

        return redirect()->route('donasi-barangs.index')
                         ->with('success', 'Data donasi barang berhasil ditambahkan!');
    }

    // 4. Menampilkan detail satu data (Show)
    public function show(DonasiBarang $donasiBarang)
    {
        // Perhatikan: 'donasi-barang.show'
        return view('donasi-barangs.show', compact('donasiBarang'));
    }

    // 5. Menampilkan form untuk mengedit data (Edit)
    public function edit(DonasiBarang $donasiBarang)
    {
        // Perhatikan: 'donasi-barang.edit'
        return view('donasi-barangs.edit', compact('donasiBarang'));
    }

    // 6. Memperbarui data di database (Update)
    public function update(Request $request, DonasiBarang $donasiBarang)
    {
        // 1. Validasi input (mirip store, tapi unique harus ignore ID sendiri)
        $validated = $request->validate([
            'kode_barang' => [
                'required', 
                'string', 
                'max:255', 
                // PENTING: Ignore unique check untuk record yang sedang diedit
                \Illuminate\Validation\Rule::unique('donasi_barangs', 'kode_barang')->ignore($donasiBarang->id),
            ],
            'nama_barang' => 'required|string|max:100',
            'kategori_barang' => 'required|string|max:50',
            'jumlah_barang' => 'required|integer|min:1',
            'kondisi_barang' => 'required|in:Baik,Rusak_Ringan,Rusak_Berat',
            'tanggal_donasi' => 'required|date',
            'deskripsi_barang' => 'nullable|string',
             
            ], [
            // --- PESAN ERROR KUSTOM (BAHASA INDONESIA) ---
            'kode_barang.required' => 'Kode barang wajib diisi.',
            'kode_barang.unique' => 'Kode barang ini sudah digunakan. Silakan gunakan kode lain.',
            'nama_barang.required' => 'Nama barang wajib diisi.',
            'kategori_barang.required' => 'Kategori barang wajib diisi.',
            'jumlah_barang.required' => 'Jumlah barang wajib diisi.',
            'jumlah_barang.integer' => 'Jumlah barang harus berupa angka.',
            'jumlah_barang.min' => 'Jumlah barang minimal 1.',
            'kondisi_barang.required' => 'Kondisi barang wajib dipilih.',
            'kondisi_barang.in' => 'Kondisi barang tidak valid.',
            'tanggal_donasi.required' => 'Tanggal donasi wajib diisi.',
            'tanggal_donasi.date' => 'Format tanggal tidak valid.',
        ]);

        // 2. Update data di database
        $donasiBarang->update($validated);

        // 3. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('donasi-barangs.index')
                        ->with('success', 'Data donasi barang berhasil diperbarui!');
    }

    // 7. Menghapus data dari database (Destroy)
    public function destroy(DonasiBarang $donasiBarang)
    {
        // 1. Hapus data dari database
        $donasiBarang->delete();

        // 2. Redirect ke halaman index dengan pesan sukses
        return redirect()->route('donasi-barangs.index')
                        ->with('success', 'Data donasi barang berhasil dihapus!');
    }
}