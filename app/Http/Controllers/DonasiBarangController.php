<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DonasiBarang;
use App\Models\KebutuhanPanti;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class DonasiBarangController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $donasiBarangs = DonasiBarang::when($search, function ($query, $search) {
            $query->where('nama_barang', 'like', "%{$search}%")
                ->orWhere('kode_barang', 'like', "%{$search}%");
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10);

        return view('donasi-barangs.index', compact('donasiBarangs', 'search'));
    }

    public function create()
    {
        return view('donasi-barangs.create');
    }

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

        // 1. Simpan data donasi barang
        DonasiBarang::create($validated);

        // 2. Cek apakah nama barang sama dengan kebutuhan panti yang belum terpenuhi
        $namaBarang = strtolower(trim($validated['nama_barang']));
        $kebutuhan = KebutuhanPanti::whereRaw('LOWER(nama_kebutuhan) = ?', [$namaBarang])
            ->where('status', '!=', 'terpenuhi')
            ->first();

        $pesan = 'Terima kasih! Donasi barang Anda berhasil dikirim dan tercatat.';

        if ($kebutuhan) {
            $sisa = $kebutuhan->jumlah_dibutuhkan - $validated['jumlah_barang'];

            if ($sisa <= 0) {
                $kebutuhan->jumlah_dibutuhkan = 0;
                $kebutuhan->status = 'terpenuhi';
                $pesan .= " Kebutuhan '{$kebutuhan->nama_kebutuhan}' kini telah terpenuhi!";
            } else {
                $kebutuhan->jumlah_dibutuhkan = $sisa;
                $kebutuhan->status = 'sebagian';
                $pesan .= " Sisa kebutuhan '{$kebutuhan->nama_kebutuhan}' sekarang {$sisa} {$kebutuhan->satuan}.";
            }

            $kebutuhan->save();
        }

        if (Auth::user()->role === 'admin') {
            return redirect()->route('donasi-barangs.index')
                ->with('success', $kebutuhan ? $pesan : 'Data donasi barang berhasil ditambahkan!');
        }

        return redirect()->route('dashboard')
            ->with('success', $pesan);
    }

    public function show(DonasiBarang $donasiBarang)
    {
        return view('donasi-barangs.show', compact('donasiBarang'));
    }

    public function edit(DonasiBarang $donasiBarang)
    {
        return view('donasi-barangs.edit', compact('donasiBarang'));
    }

    public function update(Request $request, DonasiBarang $donasiBarang)
    {
        $validated = $request->validate([
            'kode_barang' => [
                'required',
                'string',
                'max:255',
                Rule::unique('donasi_barangs', 'kode_barang')->ignore($donasiBarang->id),
            ],
            'nama_barang' => 'required|string|max:100',
            'kategori_barang' => 'required|string|max:50',
            'jumlah_barang' => 'required|integer|min:1',
            'kondisi_barang' => 'required|in:Baik,Rusak_Ringan,Rusak_Berat',
            'tanggal_donasi' => 'required|date',
            'deskripsi_barang' => 'nullable|string',
        ], [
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

        $donasiBarang->update($validated);

        return redirect()->route('donasi-barangs.index')
            ->with('success', 'Data donasi barang berhasil diperbarui!');
    }

    public function destroy(DonasiBarang $donasiBarang)
    {
        $donasiBarang->delete();

        return redirect()->route('donasi-barangs.index')
            ->with('success', 'Data donasi barang berhasil dihapus!');
    }
}