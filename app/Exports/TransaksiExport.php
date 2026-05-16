<?php

namespace App\Exports;

use App\Models\Transaksi;

class TransaksiExport
{
    protected $bulan;
    protected $tahun;
    
    public function __construct($bulan, $tahun)
    {
        $this->bulan = $bulan;
        $this->tahun = $tahun;
    }
    
    public function generate()
    {
        $transaksi = Transaksi::byPeriode($this->bulan, $this->tahun)
            ->orderBy('tanggal', 'asc')
            ->get();
        
        $totalPemasukan = Transaksi::pemasukan()
            ->byPeriode($this->bulan, $this->tahun)
            ->sum('nominal');
        
        $totalPengeluaran = Transaksi::pengeluaran()
            ->byPeriode($this->bulan, $this->tahun)
            ->sum('nominal');
        
        $saldo = $totalPemasukan - $totalPengeluaran;
        
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
        ];
        
        $periode = $namaBulan[$this->bulan] . ' ' . $this->tahun;
        
        // Generate HTML for Excel
        $html = '
        <html xmlns:x="urn:schemas-microsoft-com:office:excel">
        <head>
            <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
            <style>
                body { font-family: Arial, sans-serif; }
                .header { text-align: center; font-size: 16px; font-weight: bold; color: #1a4731; margin-bottom: 20px; }
                .summary { margin: 20px 0; }
                .summary table { border-collapse: collapse; }
                .summary td { padding: 8px; border: 1px solid #000; }
                .summary .label { font-weight: bold; width: 150px; }
                .data-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                .data-table th { background-color: #1a4731; color: white; padding: 10px; border: 1px solid #000; font-weight: bold; }
                .data-table td { padding: 8px; border: 1px solid #000; }
                .data-table tr:nth-child(even) { background-color: #f8faf9; }
                .text-right { text-align: right; }
                .text-center { text-align: center; }
            </style>
        </head>
        <body>
            <div class="header">
                <div style="font-size: 18px; margin-bottom: 5px;">Laporan Keuangan</div>
                <div style="font-size: 16px;">Masjid Raya Siti Hajar Al Madinah</div>
            </div>
            
            <table class="summary">
                <tr>
                    <td class="label">Total Pemasukan</td>
                    <td class="text-right">Rp ' . number_format($totalPemasukan, 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td class="label">Total Pengeluaran</td>
                    <td class="text-right">Rp ' . number_format($totalPengeluaran, 0, ',', '.') . '</td>
                </tr>
                <tr>
                    <td class="label">Sisa Saldo</td>
                    <td class="text-right">Rp ' . number_format($saldo, 0, ',', '.') . '</td>
                </tr>
            </table>
            
            <table class="data-table">
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th width="150">Tanggal</th>
                        <th width="300">Detail</th>
                        <th width="150">Kategori</th>
                        <th width="150">Saldo</th>
                    </tr>
                </thead>
                <tbody>';
        
        $no = 1;
        $runningBalance = 0;
        
        foreach ($transaksi as $item) {
            // Hitung saldo berjalan
            if ($item->jenis == 'pemasukan') {
                $runningBalance += $item->nominal;
            } else {
                $runningBalance -= $item->nominal;
            }
            
            // Format detail
            $detail = ucfirst($item->jenis) . ' - ' . $item->kategori;
            if ($item->keterangan) {
                $detail .= ' (' . $item->keterangan . ')';
            }
            
            $html .= '
                    <tr>
                        <td class="text-center">' . $no++ . '</td>
                        <td>' . $item->tanggal->format('d/m/Y H:i') . '</td>
                        <td>' . htmlspecialchars($detail) . '</td>
                        <td>' . htmlspecialchars($item->kategori) . '</td>
                        <td class="text-right">Rp ' . number_format($runningBalance, 0, ',', '.') . '</td>
                    </tr>';
        }
        
        $html .= '
                </tbody>
            </table>
            
            <div style="margin-top: 30px; font-size: 12px; color: #666;">
                <p>Periode: ' . $periode . '</p>
                <p>Dicetak pada: ' . now()->format('d/m/Y H:i:s') . '</p>
            </div>
        </body>
        </html>';
        
        return $html;
    }
}
