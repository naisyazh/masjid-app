# 🕌 Aplikasi Masjid Raya Siti Hajar Al Madinah

Sistem manajemen masjid berbasis web untuk mengelola kegiatan, keuangan, donasi, dan jadwal sholat.

## ✨ Fitur Utama

- 🔐 **Login dengan GPS** - Validasi lokasi untuk keamanan
- 📅 **Manajemen Event** - Kelola kegiatan masjid
- 💰 **Transaksi Keuangan** - Catat pemasukan & pengeluaran dengan tab terpisah
- 💚 **Data Donasi** - Pencatatan donasi jamaah
- 📊 **Export Laporan** - Download PDF & Excel
- 🕌 **Jadwal Sholat** - Otomatis berdasarkan lokasi (API Aladhan)
- 📄 **Laporan Keuangan** - Upload dan kelola laporan

## 🚀 Teknologi

- **Framework:** Laravel 11
- **Database:** SQLite
- **Frontend:** Tailwind CSS, Blade Templates
- **PDF:** DomPDF
- **API:** Aladhan Prayer Times API

## 📋 Instalasi

### 1. Clone Repository
```bash
git clone https://github.com/username/masjid-app.git
cd masjid-app
```

### 2. Install Dependencies
```bash
composer install
npm install
```

### 3. Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database & Lokasi
Edit file `.env`:
```env
DB_CONNECTION=sqlite

# Koordinat Masjid (Surabaya)
MASJID_NAME="Masjid Raya Siti Hajar Al Madinah"
MASJID_LATITUDE=-7.250445
MASJID_LONGITUDE=112.768845
MASJID_RADIUS=100
```

### 5. Migrasi Database
```bash
php artisan migrate --seed
```

### 6. Build Assets
```bash
npm run build
```

### 7. Jalankan Aplikasi
```bash
php artisan serve
```

Akses: `http://localhost:8000`

## 🔐 Login Admin

**Email:** `admin@masjidalIkhlas.com`  
**Password:** `admin123`

⚠️ **PENTING:** Segera ganti password setelah login pertama!

## 📍 Lokasi

**Masjid:** Masjid Raya Siti Hajar Al Madinah  
**Kota:** Surabaya, Jawa Timur  
**Koordinat:** -7.250445, 112.768845  
**Radius GPS:** 100 meter

## 📸 Screenshot

_(Tambahkan screenshot aplikasi di sini)_

## 🤝 Kontribusi

Kontribusi sangat diterima! Silakan buat Pull Request.

## 📝 Lisensi

MIT License

## 👨‍💻 Developer

Dikembangkan dengan ❤️ untuk Masjid Raya Siti Hajar Al Madinah

---

**Catatan Keamanan:**
- Jangan commit file `.env`
- Ganti password default setelah deploy
- Gunakan HTTPS untuk production
