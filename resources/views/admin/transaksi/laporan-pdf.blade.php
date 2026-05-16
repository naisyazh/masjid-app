<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Keuangan - {{ $periode }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #000;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
        }
        .summary {
            margin: 20px 0;
            background: #f5f5f5;
            padding: 15px;
            border-radius: 5px;
        }
        .summary-item {
            display: flex;
            justify-content: space-between;
            margin: 5px 0;
            padding: 5px 0;
        }
        .summary-item.total {
            border-top: 2px solid #000;
            font-weight: bold;
            font-size: 14px;
            margin-top: 10px;
            padding-top: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        .pemasukan {
            color: green;
            font-weight: bold;
        }
        .pengeluaran {
            color: red;
            font-weight: bold;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            margin-top: 80px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN KEUANGAN MASJID</h1>
        <p>Periode: {{ $periode }}</p>
        <p>Dicetak: {{ now()->format('d/m/Y H:i') }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <span>Total Pemasukan:</span>
            <span class="pemasukan">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item">
            <span>Total Pengeluaran:</span>
            <span class="pengeluaran">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</span>
        </div>
        <div class="summary-item total">
            <span>Saldo:</span>
            <span style="color: {{ $saldo >= 0 ? 'green' : 'red' }}">
                Rp {{ number_format($saldo, 0, ',', '.') }}
            </span>
        </div>
    </div>

    <h3>Detail Transaksi</h3>
    <table>
        <thead>
            <tr>
                <th width="10%">No</th>
                <th width="15%">Tanggal</th>
                <th width="15%">Jenis</th>
                <th width="20%">Kategori</th>
                <th width="20%">Nominal</th>
                <th width="20%">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($transaksi as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($item->jenis) }}</td>
                    <td>{{ $item->kategori }}</td>
                    <td class="{{ $item->jenis }}">
                        {{ $item->jenis == 'pemasukan' ? '+' : '-' }} 
                        Rp {{ number_format($item->nominal, 0, ',', '.') }}
                    </td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align: center;">Tidak ada transaksi</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Mengetahui,</p>
        <div class="signature">
            <p>_______________________</p>
            <p>Bendahara Masjid</p>
        </div>
    </div>
</body>
</html>
