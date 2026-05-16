@extends('layouts.admin')
@section('page-title', 'Transaksi Keuangan')
@section('breadcrumb', 'Transaksi')

@push('styles')
<style>
.tabs{display:flex;gap:1rem;border-bottom:2px solid #eef2ee;margin-bottom:2rem}
.tab{padding:1rem 1.5rem;font-weight:600;color:#6b7280;cursor:pointer;border-bottom:3px solid transparent;transition:all .3s}
.tab:hover{color:#1a4731}
.tab.active{color:#1a4731;border-bottom-color:#1a4731}
.tab-content{display:none}
.tab-content.active{display:block}
/* Pastikan semua teks terlihat */
body, .text-sm, .text-xs, p, td, th, label, select, input {
    color: #1f2937 !important;
}
.text-gray-500 { color: #6b7280 !important; }
.text-gray-600 { color: #4b5563 !important; }
.text-gray-700 { color: #374151 !important; }
.text-gray-800 { color: #1f2937 !important; }
.text-green-600 { color: #059669 !important; }
.text-green-800 { color: #065f46 !important; }
.text-red-600 { color: #dc2626 !important; }
.text-red-800 { color: #991b1b !important; }
.text-blue-600 { color: #2563eb !important; }
.text-blue-800 { color: #1e40af !important; }
/* Fix untuk tombol - pastikan teks putih */
.bg-blue-500, .bg-red-500, .bg-green-500,
.bg-blue-700, .bg-red-700, .bg-green-700 {
    color: #ffffff !important;
}
a.bg-blue-500, a.bg-red-500, a.bg-green-500,
a.bg-blue-700, a.bg-red-700, a.bg-green-700 {
    color: #ffffff !important;
}
</style>
@endpush

@section('content')
<div class="flex justify-between items-center mb-6">
    <div>
        <h2 class="text-2xl font-bold text-gray-800">Transaksi Keuangan</h2>
        <p class="text-gray-600 text-sm mt-1">Kelola pemasukan dan pengeluaran masjid</p>
    </div>
    <div class="flex gap-2">
        <a href="{{ route('admin.transaksi.create') }}" class="bg-blue-500 hover:bg-blue-700 font-bold py-2 px-4 rounded" style="color: #000000 !important;">
            ➕ Tambah Transaksi
        </a>
        <a href="{{ route('admin.transaksi.download', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="bg-red-500 hover:bg-red-700 font-bold py-2 px-4 rounded" style="color: #000000 !important;">
            📄 Download PDF
        </a>
        <a href="{{ route('admin.transaksi.download.excel', ['bulan' => $bulan, 'tahun' => $tahun]) }}" class="bg-green-500 hover:bg-green-700 font-bold py-2 px-4 rounded" style="color: #000000 !important;">
            📊 Download Excel
        </a>
    </div>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">✅ {{ session('success') }}</div>
@endif

<!-- Filter -->
<div class="bg-white shadow-sm rounded-lg mb-6 p-6">
    <h3 class="text-lg font-semibold mb-4">📅 Filter Periode</h3>
    <form method="GET" class="flex gap-4 items-end">
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Bulan</label>
            <select name="bulan" class="border-gray-300 rounded-md">
                @foreach(['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'] as $i => $m)
                <option value="{{ $i+1 }}" {{ $bulan==$i+1?'selected':'' }}>{{ $m }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tahun</label>
            <select name="tahun" class="border-gray-300 rounded-md">
                @for($y=now()->year;$y>=2020;$y--)
                <option value="{{ $y }}" {{ $tahun==$y?'selected':'' }}>{{ $y }}</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">🔍 Filter</button>
    </form>
</div>

<!-- Ringkasan -->
<div class="grid grid-cols-3 gap-6 mb-6">
    <div class="bg-gradient-to-br from-green-50 to-green-100 shadow-sm rounded-lg border-2 border-green-200 p-6">
        <h3 class="text-lg font-semibold text-green-800 mb-2">💰 Total Pemasukan</h3>
        <p class="text-3xl font-bold text-green-600">Rp {{ number_format($totalPemasukan,0,',','.') }}</p>
    </div>
    <div class="bg-gradient-to-br from-red-50 to-red-100 shadow-sm rounded-lg border-2 border-red-200 p-6">
        <h3 class="text-lg font-semibold text-red-800 mb-2">💸 Total Pengeluaran</h3>
        <p class="text-3xl font-bold text-red-600">Rp {{ number_format($totalPengeluaran,0,',','.') }}</p>
    </div>
    <div class="bg-gradient-to-br from-blue-50 to-blue-100 shadow-sm rounded-lg border-2 border-blue-200 p-6">
        <h3 class="text-lg font-semibold text-blue-800 mb-2">💵 Saldo</h3>
        <p class="text-3xl font-bold {{ $saldo>=0?'text-blue-600':'text-red-600' }}">Rp {{ number_format($saldo,0,',','.') }}</p>
    </div>
</div>

<!-- Tabs -->
<div class="bg-white shadow-sm rounded-lg p-6">
    <div class="tabs">
        <div class="tab active" onclick="switchTab('pemasukan')">💰 Pemasukan</div>
        <div class="tab" onclick="switchTab('pengeluaran')">💸 Pengeluaran</div>
    </div>

    <!-- Tab Pemasukan -->
    <div id="tab-pemasukan" class="tab-content active">
        <h3 class="text-lg font-semibold mb-4">📈 Data Pemasukan</h3>
        @php $pemasukan=$transaksi->where('jenis','pemasukan'); @endphp
        @if($pemasukan->isEmpty())
        <div class="text-center py-12">
            <div class="text-6xl mb-4">💰</div>
            <p class="text-gray-500">Belum ada pemasukan</p>
        </div>
        @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-green-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase">Bukti</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-green-800 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pemasukan as $item)
                <tr class="hover:bg-green-50">
                    <td class="px-6 py-4 text-sm">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->kategori }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-green-600">+ Rp {{ number_format($item->nominal,0,',','.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $item->keterangan??'-' }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($item->bukti_path)
                        <a href="{{ asset('storage/'.$item->bukti_path) }}" target="_blank" class="text-blue-600">📎 Lihat</a>
                        @else - @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <form action="{{ route('admin.transaksi.destroy',$item) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>

    <!-- Tab Pengeluaran -->
    <div id="tab-pengeluaran" class="tab-content">
        <h3 class="text-lg font-semibold mb-4">📉 Data Pengeluaran</h3>
        @php $pengeluaran=$transaksi->where('jenis','pengeluaran'); @endphp
        @if($pengeluaran->isEmpty())
        <div class="text-center py-12">
            <div class="text-6xl mb-4">💸</div>
            <p class="text-gray-500">Belum ada pengeluaran</p>
        </div>
        @else
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-red-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase">Nominal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase">Keterangan</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase">Bukti</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-red-800 uppercase">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($pengeluaran as $item)
                <tr class="hover:bg-red-50">
                    <td class="px-6 py-4 text-sm">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->kategori }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-red-600">- Rp {{ number_format($item->nominal,0,',','.') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $item->keterangan??'-' }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($item->bukti_path)
                        <a href="{{ asset('storage/'.$item->bukti_path) }}" target="_blank" class="text-blue-600">📎 Lihat</a>
                        @else - @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <form action="{{ route('admin.transaksi.destroy',$item) }}" method="POST" onsubmit="return confirm('Yakin hapus?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">🗑️ Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        @endif
    </div>
</div>

<script>
function switchTab(tab){
    document.querySelectorAll('.tab-content').forEach(t=>t.classList.remove('active'));
    document.querySelectorAll('.tab').forEach(t=>t.classList.remove('active'));
    document.getElementById('tab-'+tab).classList.add('active');
    event.target.classList.add('active');
}
</script>
@endsection
