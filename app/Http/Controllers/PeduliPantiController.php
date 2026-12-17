<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;

class PeduliPantiController extends Controller
{
    public function index()
    {
        $totalDonasi = Donation::sum('nominal');
        $jumlahTransaksi = Donation::count();

        $metodeTerbanyak = Donation::select('payment_method')
            ->selectRaw('COUNT(*) as jumlah')
            ->groupBy('payment_method')
            ->orderByDesc('jumlah')
            ->value('payment_method') ?? '-';

        $donasi = Donation::orderByDesc('donated_at')
            ->orderByDesc('id')
            ->get();

        return view('DataDonasi.index', compact(
            'totalDonasi',
            'jumlahTransaksi',
            'metodeTerbanyak',
            'donasi'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nominal' => 'required|integer|min:1000',
            'payment_method' => 'required|string|max:100',
            'donated_at' => 'required|date',
        ], [
            'nominal.required' => 'Nominal donasi wajib diisi.',
            'nominal.min' => 'Nominal donasi minimal Rp 1.000.',
            'payment_method.required' => 'Metode pembayaran wajib dipilih.',
            'donated_at.required' => 'Tanggal donasi wajib diisi.',
        ]);

        Donation::create($validated);

        return redirect()->route('dashboard')
            ->with('success', 'Terima kasih! Donasi uang Anda berhasil dikirim dan tercatat.');
    }
}