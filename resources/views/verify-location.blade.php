<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-100">
        <div class="max-w-md w-full bg-white rounded-lg shadow-lg p-8">
            <div class="text-center mb-6">
                <h2 class="text-2xl font-bold text-gray-800">Verifikasi Lokasi</h2>
                <p class="text-gray-600 mt-2">Anda harus berada di area masjid untuk mengakses sistem</p>
            </div>

            @if(session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    {{ session('error') }}
                </div>
            @endif

            <div id="location-status" class="mb-6">
                <div class="flex items-center justify-center">
                    <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-blue-500"></div>
                </div>
                <p class="text-center text-gray-600 mt-4">Mengambil lokasi Anda...</p>
            </div>

            <div id="location-info" class="hidden">
                <div class="bg-blue-50 p-4 rounded-lg mb-4">
                    <p class="text-sm text-gray-700">
                        <strong>Latitude:</strong> <span id="user-lat">-</span><br>
                        <strong>Longitude:</strong> <span id="user-lng">-</span><br>
                        <strong>Jarak dari Masjid:</strong> <span id="distance">-</span> meter
                    </p>
                </div>

                <form id="location-form" method="POST" action="{{ route('verify.location.submit') }}">
                    @csrf
                    <input type="hidden" name="latitude" id="latitude">
                    <input type="hidden" name="longitude" id="longitude">
                    
                    <button type="submit" 
                            class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-4 rounded">
                        Verifikasi & Lanjutkan
                    </button>
                </form>
            </div>

            <div id="location-error" class="hidden">
                <div class="bg-red-50 p-4 rounded-lg mb-4">
                    <p class="text-red-700 text-sm" id="error-message"></p>
                </div>
                <button onclick="getLocation()" 
                        class="w-full bg-gray-500 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded">
                    Coba Lagi
                </button>
            </div>
        </div>
    </div>

    <script>
        // Koordinat masjid (ganti dengan koordinat masjid Anda)
        const MASJID_LAT = -6.170038;
        const MASJID_LNG = 106.831215;
        const RADIUS_METER = 100;

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000; // Radius bumi dalam meter
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        function getLocation() {
            document.getElementById('location-status').classList.remove('hidden');
            document.getElementById('location-info').classList.add('hidden');
            document.getElementById('location-error').classList.add('hidden');

            if (!navigator.geolocation) {
                showError('Browser Anda tidak mendukung geolocation');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    const distance = calculateDistance(MASJID_LAT, MASJID_LNG, userLat, userLng);

                    document.getElementById('user-lat').textContent = userLat.toFixed(6);
                    document.getElementById('user-lng').textContent = userLng.toFixed(6);
                    document.getElementById('distance').textContent = distance.toFixed(2);
                    document.getElementById('latitude').value = userLat;
                    document.getElementById('longitude').value = userLng;

                    document.getElementById('location-status').classList.add('hidden');
                    document.getElementById('location-info').classList.remove('hidden');

                    if (distance > RADIUS_METER) {
                        showError(`Anda berada ${distance.toFixed(2)} meter dari masjid. Anda harus berada dalam radius ${RADIUS_METER} meter.`);
                    }
                },
                function(error) {
                    let message = 'Gagal mengambil lokasi. ';
                    switch(error.code) {
                        case error.PERMISSION_DENIED:
                            message += 'Silakan izinkan akses lokasi di browser Anda.';
                            break;
                        case error.POSITION_UNAVAILABLE:
                            message += 'Informasi lokasi tidak tersedia.';
                            break;
                        case error.TIMEOUT:
                            message += 'Permintaan lokasi timeout.';
                            break;
                        default:
                            message += 'Terjadi kesalahan.';
                    }
                    showError(message);
                }
            );
        }

        function showError(message) {
            document.getElementById('location-status').classList.add('hidden');
            document.getElementById('location-info').classList.add('hidden');
            document.getElementById('location-error').classList.remove('hidden');
            document.getElementById('error-message').textContent = message;
        }

        // Auto-run saat halaman dimuat
        window.onload = function() {
            getLocation();
        };
    </script>
</x-guest-layout>
