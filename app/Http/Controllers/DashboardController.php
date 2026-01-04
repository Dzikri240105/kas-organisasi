<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kas;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $query = Kas::query();

        // FILTER TANGGAL
        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal', $request->tanggal);
        }

        // FILTER BULAN
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan);
        }

        // FILTER TAHUN
        if ($request->filled('tahun')) {
            $query->whereYear('tanggal', $request->tahun);
        }

        // RIWAYAT
        $riwayat = $query->orderBy('tanggal', 'desc')->get();

        // HITUNG SALDO
        $totalMasuk  = (clone $query)->where('jenis', 'masuk')->sum('jumlah');
        $totalKeluar = (clone $query)->where('jenis', 'keluar')->sum('jumlah');
        $saldo = $totalMasuk - $totalKeluar;

        return view('dashboard', compact(
            'riwayat',
            'totalMasuk',
            'totalKeluar',
            'saldo'
        ));
    }
}
