@extends('layouts.admin')

@section('page-title', 'Tambah Transaksi')
@section('breadcrumb', 'Transaksi / Tambah')

@section('content')
    <div class="max-w-3xl mx-auto">
        <div class="mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Transaksi</h2>
            <p class="text-gray-600 text-sm mt-1">Catat pemasukan atau pengeluaran masjid</p>
        </div>

        <div class="bg-white overflow-hidden shadow-sm rounded-lg">
            <div class="p-6">
                <form action="{{ route('admin.transaksi.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <!-- Jenis Transaksi -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Jenis Transaksi <span class="text-red-500">*</span>
                        </label>
                        <div class="flex gap-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="jenis" value="pemasukan" 
                                       class="form-radio text-green-600" required checked>
                                <span class="ml-2">Pemasukan</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="jenis" value="pengeluaran" 
                                       class="form-radio text-red-600" required>
                                <span class="ml-2">Pengeluaran</span>
                            </label>
                        </div>
                        @error('jenis')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Kategori -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Kategori <span class="text-red-500">*</span>
                        </label>
                        <select name="kategori" class="w-full border-gray-300 rounded-md shadow-sm" required>
                            <option value="">Pilih Kategori</option>
                            <optgroup label="Pemasukan">
                                <option value="Donasi">Donasi</option>
                                <option value="Infaq Jumat">Infaq Jumat</option>
                                <option value="Kotak Amal">Kotak Amal</option>
                                <option value="Zakat">Zakat</option>
                                <option value="Hibah">Hibah</option>
                                <option value="Lainnya">Lainnya</option>
                            </optgroup>
                            <optgroup label="Pengeluaran">
                                <option value="Listrik & Air">Listrik & Air</option>
                                <option value="Kebersihan">Kebersihan</option>
                                <option value="Pemeliharaan">Pemeliharaan</option>
                                <option value="Konsumsi">Konsumsi</option>
                                <option value="ATK">Alat Tulis Kantor</option>
                                <option value="Honorarium">Honorarium</option>
                                <option value="Lainnya">Lainnya</option>
                            </optgroup>
                        </select>
                        @error('kategori')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Nominal -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nominal (Rp) <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="nominal" min="0" step="0.01"
                               class="w-full border-gray-300 rounded-md shadow-sm" 
                               placeholder="Contoh: 500000" required>
                        @error('nominal')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tanggal -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Tanggal <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}"
                               class="w-full border-gray-300 rounded-md shadow-sm" required>
                        @error('tanggal')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Keterangan -->
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Keterangan
                        </label>
                        <textarea name="keterangan" rows="3" 
                                  class="w-full border-gray-300 rounded-md shadow-sm"
                                  placeholder="Keterangan tambahan (opsional)"></textarea>
                        @error('keterangan')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Bukti -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Bukti Transaksi (Foto/PDF)
                        </label>
                        <input type="file" name="bukti" accept="image/*,.pdf"
                               class="w-full border-gray-300 rounded-md shadow-sm">
                        <p class="text-xs text-gray-500 mt-1">Format: JPG, PNG, PDF. Maksimal 2MB</p>
                        @error('bukti')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tombol -->
                    <div class="flex gap-2">
                        <button type="submit" 
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            Simpan Transaksi
                        </button>
                        <a href="{{ route('admin.transaksi.index') }}" 
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
