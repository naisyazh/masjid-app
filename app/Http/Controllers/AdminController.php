<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Event;
use App\Models\Keuangan;
use App\Models\Transaksi;

class AdminController extends Controller
{
    public function index()
    {
        $totalEvents     = Event::count();
        $totalDonations  = Donation::count();
        $totalDonasi     = Donation::sum('nominal');
        $totalKeuangan   = Keuangan::count();
        $recentEvents    = Event::latest()->take(5)->get();
        $recentDonations = Donation::latest()->take(5)->get();

        // Data Transaksi Bulan Ini
        $bulanIni = now()->month;
        $tahunIni = now()->year;
        
        $totalPemasukan = Transaksi::pemasukan()
            ->byPeriode($bulanIni, $tahunIni)
            ->sum('nominal');
        
        $totalPengeluaran = Transaksi::pengeluaran()
            ->byPeriode($bulanIni, $tahunIni)
            ->sum('nominal');
        
        $saldoBulanIni = $totalPemasukan - $totalPengeluaran;
        
        $recentTransaksi = Transaksi::latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'totalEvents', 'totalDonations', 'totalDonasi',
            'totalKeuangan', 'recentEvents', 'recentDonations',
            'totalPemasukan', 'totalPengeluaran', 'saldoBulanIni', 'recentTransaksi'
        ));
    }
}
