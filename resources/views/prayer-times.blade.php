<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Jadwal Sholat - Masjid</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-green-50 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <div class="max-w-4xl mx-auto">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-lg p-6 mb-6 text-center">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">🕌 Jadwal Waktu Sholat</h1>
                <p class="text-gray-600">Masjid Raya Siti Hajar Al Madinah, Surabaya</p>
            </div>

            <!-- Status -->
            <div id="loading" class="bg-white rounded-lg shadow-lg p-8 text-center">
                <div class="animate-spin rounded-full h-16 w-16 border-b-2 border-blue-500 mx-auto mb-4"></div>
                <p class="text-gray-600">Mengambil lokasi dan jadwal sholat...</p>
            </div>

            <!-- Error -->
            <div id="error" class="hidden bg-red-100 border border-red-400 rounded-lg p-6">
                <p class="text-red-700 mb-4" id="error-message"></p>
                <button onclick="loadPrayerTimes()" 
                        class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                    Coba Lagi
                </button>
            </div>

            <!-- Jadwal Sholat -->
            <div id="prayer-times" class="hidden">
                <!-- Info Lokasi & Tanggal -->
                <div class="bg-white rounded-lg shadow-lg p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Masehi</p>
                            <p class="text-lg font-semibold" id="date-gregorian">-</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-600">Tanggal Hijriyah</p>
                            <p class="text-lg font-semibold" id="date-hijri">-</p>
                        </div>
                    </div>
                    <div class="mt-4 text-sm text-gray-500">
                        <p>📍 <span id="location-name">Surabaya, Jawa Timur</span></p>
                        <p class="text-xs mt-1">Koordinat: <span id="location-coords">-</span></p>
                    </div>
                </div>

                <!-- Kartu Waktu Sholat -->
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    <!-- Subuh -->
                    <div class="bg-gradient-to-br from-indigo-500 to-purple-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90">Subuh</p>
                            <p class="text-3xl font-bold mt-2" id="time-fajr">--:--</p>
                        </div>
                    </div>

                    <!-- Terbit -->
                    <div class="bg-gradient-to-br from-yellow-400 to-orange-500 rounded-lg shadow-lg p-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90">Terbit</p>
                            <p class="text-3xl font-bold mt-2" id="time-sunrise">--:--</p>
                        </div>
                    </div>

                    <!-- Dzuhur -->
                    <div class="bg-gradient-to-br from-blue-500 to-cyan-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90">Dzuhur</p>
                            <p class="text-3xl font-bold mt-2" id="time-dhuhr">--:--</p>
                        </div>
                    </div>

                    <!-- Ashar -->
                    <div class="bg-gradient-to-br from-green-500 to-teal-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90">Ashar</p>
                            <p class="text-3xl font-bold mt-2" id="time-asr">--:--</p>
                        </div>
                    </div>

                    <!-- Maghrib -->
                    <div class="bg-gradient-to-br from-orange-500 to-red-600 rounded-lg shadow-lg p-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90">Maghrib</p>
                            <p class="text-3xl font-bold mt-2" id="time-maghrib">--:--</p>
                        </div>
                    </div>

                    <!-- Isya -->
                    <div class="bg-gradient-to-br from-gray-700 to-gray-900 rounded-lg shadow-lg p-6 text-white">
                        <div class="text-center">
                            <p class="text-sm opacity-90">Isya</p>
                            <p class="text-3xl font-bold mt-2" id="time-isha">--:--</p>
                        </div>
                    </div>
                </div>

                <!-- Tombol Refresh -->
                <div class="mt-6 text-center">
                    <button onclick="loadPrayerTimes()" 
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg shadow-lg">
                        🔄 Perbarui Jadwal
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Default koordinat Surabaya
        const DEFAULT_LAT = -7.250445;
        const DEFAULT_LNG = 112.768845;

        function loadPrayerTimes() {
            document.getElementById('loading').classList.remove('hidden');
            document.getElementById('error').classList.add('hidden');
            document.getElementById('prayer-times').classList.add('hidden');

            if (!navigator.geolocation) {
                // Jika tidak support GPS, pakai koordinat default
                console.log('Browser tidak support geolocation, menggunakan koordinat default Surabaya');
                fetchPrayerTimes(DEFAULT_LAT, DEFAULT_LNG);
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    fetchPrayerTimes(lat, lng);
                },
                function(error) {
                    // Jika GPS error, pakai koordinat default
                    console.log('GPS error, menggunakan koordinat default Surabaya');
                    fetchPrayerTimes(DEFAULT_LAT, DEFAULT_LNG);
                },
                {
                    timeout: 5000,
                    maximumAge: 0
                }
            );
        }

        function fetchPrayerTimes(lat, lng) {
            fetch(`/api/prayer-times?latitude=${lat}&longitude=${lng}`)
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        displayPrayerTimes(data.data, data.location);
                    } else {
                        showError(data.message || 'Gagal mengambil data waktu sholat');
                    }
                })
                .catch(error => {
                    showError('Terjadi kesalahan saat mengambil data: ' + error.message);
                });
        }

        function displayPrayerTimes(data, location) {
            document.getElementById('time-fajr').textContent = data.fajr;
            document.getElementById('time-sunrise').textContent = data.sunrise;
            document.getElementById('time-dhuhr').textContent = data.dhuhr;
            document.getElementById('time-asr').textContent = data.asr;
            document.getElementById('time-maghrib').textContent = data.maghrib;
            document.getElementById('time-isha').textContent = data.isha;
            
            document.getElementById('date-gregorian').textContent = data.date;
            document.getElementById('date-hijri').textContent = data.hijri;
            
            // Konversi ke number dulu sebelum toFixed
            const lat = parseFloat(location.latitude);
            const lng = parseFloat(location.longitude);
            
            // Cek apakah menggunakan koordinat default Surabaya
            const isDefaultLocation = (
                Math.abs(lat - DEFAULT_LAT) < 0.001 && 
                Math.abs(lng - DEFAULT_LNG) < 0.001
            );
            
            if (isDefaultLocation) {
                document.getElementById('location-name').textContent = 'Surabaya, Jawa Timur';
            } else {
                document.getElementById('location-name').textContent = 'Lokasi Anda';
            }
            
            document.getElementById('location-coords').textContent = 
                `${lat.toFixed(4)}, ${lng.toFixed(4)}`;

            document.getElementById('loading').classList.add('hidden');
            document.getElementById('prayer-times').classList.remove('hidden');
        }

        function showError(message) {
            document.getElementById('loading').classList.add('hidden');
            document.getElementById('prayer-times').classList.add('hidden');
            document.getElementById('error').classList.remove('hidden');
            document.getElementById('error-message').textContent = message;
        }

        // Auto-load saat halaman dimuat
        window.onload = function() {
            loadPrayerTimes();
        };
    </script>
</body>
</html>
