<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Koordinat Lokasi Masjid
    |--------------------------------------------------------------------------
    |
    | Koordinat GPS masjid untuk validasi lokasi login.
    | Ganti dengan koordinat masjid Anda yang sebenarnya.
    |
    | Cara mendapatkan koordinat:
    | 1. Buka Google Maps
    | 2. Klik kanan pada lokasi masjid
    | 3. Pilih koordinat yang muncul (akan otomatis ter-copy)
    |
    | Contoh koordinat:
    | - Masjid Istiqlal Jakarta: -6.170038, 106.831215
    | - Masjid Agung Demak: -6.891944, 110.639167
    |
    */

    'latitude' => env('MASJID_LATITUDE', -7.250445),
    'longitude' => env('MASJID_LONGITUDE', 112.768845),

    /*
    |--------------------------------------------------------------------------
    | Radius Validasi (dalam meter)
    |--------------------------------------------------------------------------
    |
    | Jarak maksimal dari masjid yang diperbolehkan untuk login.
    | Default: 100 meter
    |
    */

    'radius_meter' => env('MASJID_RADIUS_METER', 100),

    /*
    |--------------------------------------------------------------------------
    | Nama Masjid
    |--------------------------------------------------------------------------
    */

    'name' => env('MASJID_NAME', 'Masjid Raya Siti Hajar Al-Madinah'),

    /*
    |--------------------------------------------------------------------------
    | Informasi Kontak
    |--------------------------------------------------------------------------
    */

    'contact' => [
        'phone' => env('MASJID_PHONE', ''),
        'email' => env('MASJID_EMAIL', 'info@masjid.com'),
        'address' => env('MASJID_ADDRESS', ''),
    ],

];
