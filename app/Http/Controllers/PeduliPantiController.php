<?php

namespace App\Http\Controllers;

use App\Models\Donation;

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
}