<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckLocation
{
    /**
     * Koordinat masjid yang valid (ganti dengan koordinat masjid Anda)
     * Contoh: Masjid Istiqlal Jakarta
     */
    private const MASJID_LATITUDE = -6.170038;
    private const MASJID_LONGITUDE = 106.831215;
    
    /**
     * Radius dalam meter (misalnya 100 meter dari masjid)
     */
    private const RADIUS_METER = 100;

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Skip untuk route tertentu (login, logout, dll)
        if ($request->routeIs('login') || $request->routeIs('logout')) {
            return $next($request);
        }

        // Cek apakah user sudah login
        if (!auth()->check()) {
            return $next($request);
        }

        // Ambil koordinat dari request
        $userLat = $request->input('latitude') ?? $request->header('X-Latitude');
        $userLng = $request->input('longitude') ?? $request->header('X-Longitude');

        // Jika tidak ada koordinat, redirect ke halaman verifikasi lokasi
        if (!$userLat || !$userLng) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Lokasi diperlukan',
                    'message' => 'Silakan aktifkan GPS dan izinkan akses lokasi'
                ], 403);
            }
            
            return redirect()->route('verify.location')
                ->with('error', 'Silakan verifikasi lokasi Anda terlebih dahulu');
        }

        // Hitung jarak menggunakan formula Haversine
        $distance = $this->calculateDistance(
            self::MASJID_LATITUDE,
            self::MASJID_LONGITUDE,
            $userLat,
            $userLng
        );

        // Jika di luar radius, tolak akses
        if ($distance > self::RADIUS_METER) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'Lokasi tidak valid',
                    'message' => 'Anda harus berada di area masjid untuk mengakses sistem ini',
                    'distance' => round($distance, 2) . ' meter dari masjid'
                ], 403);
            }
            
            return redirect()->route('verify.location')
                ->with('error', 'Anda harus berada di area masjid (radius ' . self::RADIUS_METER . ' meter). Jarak Anda: ' . round($distance, 2) . ' meter');
        }

        // Update lokasi terakhir user
        auth()->user()->update([
            'latitude' => $userLat,
            'longitude' => $userLng,
            'last_location_check' => now(),
        ]);

        return $next($request);
    }

    /**
     * Hitung jarak antara dua koordinat menggunakan formula Haversine
     * 
     * @return float Jarak dalam meter
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2): float
    {
        $earthRadius = 6371000; // Radius bumi dalam meter

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) * sin($dLat / 2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon / 2) * sin($dLon / 2);

        $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

        return $earthRadius * $c;
    }
}
