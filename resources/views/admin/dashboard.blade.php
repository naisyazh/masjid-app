@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('breadcrumb', 'Dashboard')

@push('styles')
<style>
    .stats-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:1.5rem; margin-bottom:2rem; }
    .stat-box { background:#fff; border-radius:18px; padding:1.75rem; border:1px solid #eef2ee; box-shadow:0 2px 12px rgba(0,0,0,.04); position:relative; overflow:hidden; transition:transform .2s; }
    .stat-box:hover { transform:translateY(-3px); }
    .stat-box::before { content:''; position:absolute; top:0; left:0; right:0; height:4px; border-radius:18px 18px 0 0; }
    .stat-box.green::before { background:linear-gradient(to right,#1a4731,#52b788); }
    .stat-box.gold::before { background:linear-gradient(to right,#c9a227,#e8c547); }
    .stat-box.blue::before { background:linear-gradient(to right,#3b82f6,#60a5fa); }
    .stat-box.red::before { background:linear-gradient(to right,#dc2626,#ef4444); }
    .stat-icon { width:48px; height:48px; border-radius:14px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; margin-bottom:1rem; }
    .stat-icon.green { background:#d1fae5; }
    .stat-icon.gold { background:#fef9c3; }
    .stat-icon.blue { background:#dbeafe; }
    .stat-icon.red { background:#fee2e2; }
    .stat-val { font-size:2rem; font-weight:800; color:#0d2318 !important; line-height:1; margin-bottom:.4rem; }
    .stat-lbl { font-size:.82rem; color:#6b7280 !important; font-weight:500; }
    .stat-link { display:inline-block; margin-top:.5rem; font-size:.75rem; color:#1a4731 !important; font-weight:600; text-decoration:none; }
    .stat-link:hover { color:#c9a227 !important; }

    .grid-3 { display:grid; grid-template-columns:repeat(3,1fr); gap:1.5rem; margin-bottom:1.5rem; }
    .card { background:#fff; border-radius:18px; border:1px solid #eef2ee; box-shadow:0 2px 12px rgba(0,0,0,.04); overflow:hidden; }
    
    /* Pastikan semua teks terlihat */
    h1, h2, h3, h4, h5, h6, p, div, span, a, label { color: #1f2937 !important; }
    .text-gray-600 { color: #4b5563 !important; }
    .text-gray-800 { color: #1f2937 !important; }
    
    @media(max-width:1024px){ .stats-grid{grid-template-columns:repeat(2,1fr);} .grid-3{grid-template-columns:1fr;} }
    @media(max-width:600px){ .stats-grid{grid-template-columns:1fr 1fr;} }
</style>
@endpush

@section('content')

{{-- Greeting --}}
<div style="margin-bottom:2rem">
    <h1 style="font-size:1.6rem;font-weight:800;color:#0d2318 !important">Selamat Datang, {{ auth()->user()->name }}! 👋</h1>
    <p style="color:#6b7280 !important;font-size:.9rem;margin-top:.3rem">{{ now()->translatedFormat('l, d F Y') }} — Semoga hari ini penuh berkah.</p>
</div>

{{-- Stats Utama --}}
<div class="stats-grid">
    <div class="stat-box green">
        <div class="stat-icon green">📅</div>
        <div class="stat-val">{{ $totalEvents }}</div>
        <div class="stat-lbl">Total Event</div>
        <a href="{{ route('admin.events.index') }}" class="stat-link">Lihat Detail →</a>
    </div>
    
    <div class="stat-box gold">
        <div class="stat-icon gold">💚</div>
        <div class="stat-val">Rp {{ number_format($totalDonasi, 0, ',', '.') }}</div>
        <div class="stat-lbl">Total Donasi</div>
        <a href="{{ route('admin.donations.index') }}" class="stat-link">Lihat Detail →</a>
    </div>
    
    <div class="stat-box blue">
        <div class="stat-icon blue">💰</div>
        <div class="stat-val">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div>
        <div class="stat-lbl">Pemasukan Bulan Ini</div>
        <a href="{{ route('admin.transaksi.index') }}" class="stat-link">Lihat Detail →</a>
    </div>
    
    <div class="stat-box red">
        <div class="stat-icon red">💸</div>
        <div class="stat-val">Rp {{ number_format($totalPengeluaran, 0, ',', '.') }}</div>
        <div class="stat-lbl">Pengeluaran Bulan Ini</div>
        <a href="{{ route('admin.transaksi.index') }}" class="stat-link">Lihat Detail →</a>
    </div>
</div>

{{-- Saldo & Info Card --}}
<div class="grid-3">
    <div class="card">
        <div style="padding:1.5rem;text-align:center">
            <div style="font-size:.85rem;color:#6b7280 !important;margin-bottom:.5rem">💵 Saldo Bulan Ini</div>
            <div style="font-size:2rem;font-weight:800;color:{{ $saldoBulanIni >= 0 ? '#0d9488' : '#dc2626' }} !important">
                Rp {{ number_format($saldoBulanIni, 0, ',', '.') }}
            </div>
            <div style="font-size:.75rem;color:{{ $saldoBulanIni >= 0 ? '#0d9488' : '#dc2626' }} !important;margin-top:.5rem">
                {{ $saldoBulanIni >= 0 ? '✅ Surplus' : '⚠️ Defisit' }}
            </div>
        </div>
    </div>
    
    <div class="card">
        <div style="padding:1.5rem;text-align:center">
            <div style="font-size:.85rem;color:#6b7280 !important;margin-bottom:.5rem">📊 Total Data Donasi</div>
            <div style="font-size:2rem;font-weight:800;color:#7c3aed !important">{{ $totalDonations }}</div>
            <a href="{{ route('admin.donations.index') }}" style="font-size:.75rem;color:#7c3aed !important;margin-top:.5rem;display:inline-block">Lihat Detail →</a>
        </div>
    </div>
    
    <div class="card">
        <div style="padding:1.5rem;text-align:center">
            <div style="font-size:.85rem;color:#6b7280 !important;margin-bottom:.5rem">📁 Laporan Keuangan</div>
            <div style="font-size:2rem;font-weight:800;color:#c9a227 !important">{{ $totalKeuangan }}</div>
            <a href="{{ route('admin.keuangan.index') }}" style="font-size:.75rem;color:#c9a227 !important;margin-top:.5rem;display:inline-block">Lihat Detail →</a>
        </div>
    </div>
</div>

{{-- Quick Actions --}}
<div class="card">
    <div style="padding:1.5rem">
        <h3 style="font-size:1.1rem;font-weight:700;color:#0d2318 !important;margin-bottom:1rem">⚡ Aksi Cepat</h3>
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:1rem">
            <a href="{{ route('admin.events.create') }}" 
               style="display:flex;align-items:center;gap:.75rem;padding:1rem;background:#f8faf9;border-radius:12px;text-decoration:none;transition:background .2s"
               onmouseover="this.style.background='#eef2ee'" 
               onmouseout="this.style.background='#f8faf9'">
                <span style="font-size:1.5rem">📅</span>
                <div>
                    <div style="font-weight:600;color:#0d2318 !important;font-size:.9rem">Tambah Event</div>
                    <div style="font-size:.75rem;color:#6b7280 !important">Buat kegiatan baru</div>
                </div>
            </a>
            
            <a href="{{ route('admin.donations.create') }}" 
               style="display:flex;align-items:center;gap:.75rem;padding:1rem;background:#f8faf9;border-radius:12px;text-decoration:none;transition:background .2s"
               onmouseover="this.style.background='#eef2ee'" 
               onmouseout="this.style.background='#f8faf9'">
                <span style="font-size:1.5rem">💚</span>
                <div>
                    <div style="font-weight:600;color:#0d2318 !important;font-size:.9rem">Catat Donasi</div>
                    <div style="font-size:.75rem;color:#6b7280 !important">Input donasi masuk</div>
                </div>
            </a>
            
            <a href="{{ route('admin.transaksi.create') }}" 
               style="display:flex;align-items:center;gap:.75rem;padding:1rem;background:#f8faf9;border-radius:12px;text-decoration:none;transition:background .2s"
               onmouseover="this.style.background='#eef2ee'" 
               onmouseout="this.style.background='#f8faf9'">
                <span style="font-size:1.5rem">💰</span>
                <div>
                    <div style="font-weight:600;color:#0d2318 !important;font-size:.9rem">Tambah Transaksi</div>
                    <div style="font-size:.75rem;color:#6b7280 !important">Pemasukan/Pengeluaran</div>
                </div>
            </a>
            
            <a href="{{ route('admin.keuangan.create') }}" 
               style="display:flex;align-items:center;gap:.75rem;padding:1rem;background:#f8faf9;border-radius:12px;text-decoration:none;transition:background .2s"
               onmouseover="this.style.background='#eef2ee'" 
               onmouseout="this.style.background='#f8faf9'">
                <span style="font-size:1.5rem">📄</span>
                <div>
                    <div style="font-weight:600;color:#0d2318 !important;font-size:.9rem">Upload Laporan</div>
                    <div style="font-size:.75rem;color:#6b7280 !important">Laporan keuangan</div>
                </div>
            </a>
        </div>
    </div>
</div>

@endsection
