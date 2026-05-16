<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\DonationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\KeuanganController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\PrayerTimeController;
use App\Models\Event;
use Illuminate\Support\Facades\Route;

// ─── Landing Page ────────────────────────────────────────────────
Route::get('/', function () {
    $events = Event::where('tanggal', '>=', now()->toDateString())
        ->orderBy('tanggal')
        ->take(6)
        ->get();
    return view('welcome', compact('events'));
})->name('home');

// ─── Jadwal Sholat (Public) ──────────────────────────────────────
Route::get('/jadwal-sholat', [PrayerTimeController::class, 'index'])->name('prayer.times');

// ─── API Prayer Times ────────────────────────────────────────────
Route::get('/api/prayer-times', [PrayerTimeController::class, 'getByLocation']);

// ─── Location Verification ───────────────────────────────────────
Route::get('/verify-location', function () {
    return view('verify-location');
})->name('verify.location');

Route::post('/verify-location', function (\Illuminate\Http\Request $request) {
    $validated = $request->validate([
        'latitude' => 'required|numeric',
        'longitude' => 'required|numeric',
    ]);
    
    // Simpan ke session untuk digunakan middleware
    session([
        'user_latitude' => $validated['latitude'],
        'user_longitude' => $validated['longitude'],
    ]);
    
    return redirect()->route('admin.dashboard');
})->name('verify.location.submit');

// ─── Admin Area (requires auth) ──────────────────────────────────
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/', [AdminController::class, 'index'])->name('dashboard');

    // Events
    Route::get('events',               [EventController::class, 'index'])->name('events.index');
    Route::get('events/create',        [EventController::class, 'create'])->name('events.create');
    Route::post('events',              [EventController::class, 'store'])->name('events.store');
    Route::get('events/{event}/edit',  [EventController::class, 'edit'])->name('events.edit');
    Route::put('events/{event}',       [EventController::class, 'update'])->name('events.update');
    Route::delete('events/{event}',    [EventController::class, 'destroy'])->name('events.destroy');

    // Donations
    Route::get('donations',            [DonationController::class, 'index'])->name('donations.index');
    Route::get('donations/create',     [DonationController::class, 'create'])->name('donations.create');
    Route::post('donations',           [DonationController::class, 'store'])->name('donations.store');
    Route::delete('donations/{donation}', [DonationController::class, 'destroy'])->name('donations.destroy');

    // Transaksi (Pemasukan & Pengeluaran)
    Route::get('transaksi',            [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/create',     [TransaksiController::class, 'create'])->name('transaksi.create');
    Route::post('transaksi',           [TransaksiController::class, 'store'])->name('transaksi.store');
    Route::delete('transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->name('transaksi.destroy');
    Route::get('transaksi/download',   [TransaksiController::class, 'downloadLaporan'])->name('transaksi.download');
    Route::get('transaksi/download-excel', [TransaksiController::class, 'downloadExcel'])->name('transaksi.download.excel');

    // Keuangan
    Route::get('keuangan',             [KeuanganController::class, 'index'])->name('keuangan.index');
    Route::get('keuangan/create',      [KeuanganController::class, 'create'])->name('keuangan.create');
    Route::post('keuangan',            [KeuanganController::class, 'store'])->name('keuangan.store');
    Route::delete('keuangan/{keuangan}', [KeuanganController::class, 'destroy'])->name('keuangan.destroy');

    // Profile
    Route::get('profile',   [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';