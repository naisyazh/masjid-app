<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class PrayerTimeController extends Controller
{
    /**
     * Mendapatkan waktu sholat berdasarkan koordinat GPS
     */
    public function getByLocation(Request $request)
    {
        $validated = $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
        ]);

        $latitude = $validated['latitude'];
        $longitude = $validated['longitude'];
        
        // Gunakan API Aladhan untuk mendapatkan waktu sholat
        // Method: 20 untuk Indonesia (Kementerian Agama)
        $response = Http::get('https://api.aladhan.com/v1/timings', [
            'latitude' => $latitude,
            'longitude' => $longitude,
            'method' => 20, // Kementerian Agama Indonesia
            'school' => 0,  // Shafi'i
        ]);

        if ($response->successful()) {
            $data = $response->json();
            
            return response()->json([
                'success' => true,
                'data' => [
                    'fajr' => $data['data']['timings']['Fajr'],
                    'sunrise' => $data['data']['timings']['Sunrise'],
                    'dhuhr' => $data['data']['timings']['Dhuhr'],
                    'asr' => $data['data']['timings']['Asr'],
                    'maghrib' => $data['data']['timings']['Maghrib'],
                    'isha' => $data['data']['timings']['Isha'],
                    'date' => $data['data']['date']['readable'],
                    'hijri' => $data['data']['date']['hijri']['date'],
                ],
                'location' => [
                    'latitude' => $latitude,
                    'longitude' => $longitude,
                ]
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Gagal mengambil data waktu sholat'
        ], 500);
    }

    /**
     * Halaman tampilan waktu sholat
     */
    public function index()
    {
        return view('prayer-times');
    }
}
