<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);
        
        $transaksi = Transaksi::byPeriode($bulan, $tahun)
            ->orderBy('tanggal', 'desc')
            ->get();
        
        $totalPemasukan = Transaksi::pemasukan()
            ->byPeriode($bulan, $tahun)
            ->sum('nominal');
        
        $totalPengeluaran = Transaksi::pengeluaran()
            ->byPeriode($bulan, $tahun)
            ->sum('nominal');
        
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        return view('admin.transaksi.index', compact(
            'transaksi',
            'totalPemasukan',
            'totalPengeluaran',
            'saldo',
            'bulan',
            'tahun'
        ));
    }

    public function create()
    {
        return view('admin.transaksi.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => 'required|in:pemasukan,pengeluaran',
            'kategori' => 'required|string|max:255',
            'nominal' => 'required|numeric|min:0',
            'tanggal' => 'required|date',
            'keterangan' => 'nullable|string',
            'bukti' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('transaksi', 'public');
        }

        Transaksi::create([
            'jenis' => $validated['jenis'],
            'kategori' => $validated['kategori'],
            'nominal' => $validated['nominal'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti_path' => $buktiPath,
        ]);

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil ditambahkan!');
    }

    public function destroy(Transaksi $transaksi)
    {
        if ($transaksi->bukti_path) {
            Storage::disk('public')->delete($transaksi->bukti_path);
        }
        
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus!');
    }

    public function downloadLaporan(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);
        
        $transaksi = Transaksi::byPeriode($bulan, $tahun)
            ->orderBy('tanggal', 'asc')
            ->get();
        
        $totalPemasukan = Transaksi::pemasukan()
            ->byPeriode($bulan, $tahun)
            ->sum('nominal');
        
        $totalPengeluaran = Transaksi::pengeluaran()
            ->byPeriode($bulan, $tahun)
            ->sum('nominal');
        
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $periode = $namaBulan[$bulan] . ' ' . $tahun;
        
        try {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.transaksi.laporan-pdf', compact(
                'transaksi',
                'totalPemasukan',
                'totalPengeluaran',
                'saldo',
                'periode'
            ));
            
            return $pdf->download('Laporan-Keuangan-' . $periode . '.pdf');
        } catch (\Exception $e) {
            return redirect()->route('admin.transaksi.index')
                ->with('error', 'Gagal generate PDF. Pastikan package DomPDF sudah terinstall.');
        }
    }

    public function downloadExcel(Request $request)
    {
        $bulan = $request->get('bulan', now()->month);
        $tahun = $request->get('tahun', now()->year);
        
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $periode = $namaBulan[$bulan] . ' ' . $tahun;
        $filename = 'Laporan-Keuangan-' . $periode . '.xls';
        
        $export = new \App\Exports\TransaksiExport($bulan, $tahun);
        $html = $export->generate();
        
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel; charset=utf-8')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->header('Pragma', 'no-cache')
            ->header('Cache-Control', 'must-revalidate, post-check=0, pre-check=0')
            ->header('Expires', '0');
    }
}
