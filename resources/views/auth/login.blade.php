<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - Masjid Raya Siti Hajar Al-Madinah</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #0a3d2c 0%, #1a5c45 50%, #0f4d38 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow: hidden;
        }
        body::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(201,162,39,0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
        }
        @keyframes rotate {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
        .login-container {
            background: rgba(255, 255, 255, 0.98);
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            overflow: hidden;
            max-width: 1000px;
            width: 100%;
            display: grid;
            grid-template-columns: 1fr 1fr;
            position: relative;
            z-index: 1;
        }
        .login-left {
            background: linear-gradient(135deg, #0d3d2c 0%, #1a5c45 100%);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            position: relative;
        }
        .login-left::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100"><circle cx="50" cy="50" r="40" fill="none" stroke="rgba(201,162,39,0.1)" stroke-width="0.5"/></svg>');
            background-size: 100px 100px;
            opacity: 0.3;
        }
        .mosque-icon {
            font-size: 80px;
            margin-bottom: 20px;
            filter: drop-shadow(0 4px 8px rgba(0,0,0,0.2));
        }
        .login-left h1 {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 12px;
            line-height: 1.3;
        }
        .login-left p {
            font-size: 15px;
            opacity: 0.9;
            line-height: 1.6;
        }
        .login-left .divider {
            width: 60px;
            height: 3px;
            background: #c9a227;
            margin: 20px auto;
            border-radius: 2px;
        }
        .login-right {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
        .login-header {
            margin-bottom: 35px;
        }
        .login-header h2 {
            font-size: 28px;
            font-weight: 700;
            color: #0d3d2c;
            margin-bottom: 8px;
        }
        .login-header p {
            color: #6b7280;
            font-size: 14px;
        }
        .alert {
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
            animation: slideDown 0.3s ease;
        }
        @keyframes slideDown {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .alert-success {
            background: #d1fae5;
            border: 1px solid #6ee7b7;
            color: #065f46;
        }
        .alert-error {
            background: #fee2e2;
            border: 1px solid #fca5a5;
            color: #991b1b;
        }
        .alert-info {
            background: #dbeafe;
            border: 1px solid #93c5fd;
            color: #1e40af;
        }
        .form-group {
            margin-bottom: 24px;
        }
        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #374151;
            margin-bottom: 8px;
        }
        .form-input {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid #e5e7eb;
            border-radius: 12px;
            font-size: 15px;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s;
            background: #f9fafb;
        }
        .form-input:focus {
            outline: none;
            border-color: #1a5c45;
            background: white;
            box-shadow: 0 0 0 4px rgba(26, 92, 69, 0.1);
        }
        .form-checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 24px;
        }
        .form-checkbox input {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .form-checkbox label {
            font-size: 14px;
            color: #6b7280;
            cursor: pointer;
        }
        .btn-login {
            width: 100%;
            padding: 16px;
            background: linear-gradient(135deg, #1a5c45 0%, #0d3d2c 100%);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-family: 'Poppins', sans-serif;
            box-shadow: 0 4px 12px rgba(26, 92, 69, 0.3);
        }
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(26, 92, 69, 0.4);
        }
        .btn-login:active {
            transform: translateY(0);
        }
        .forgot-password {
            text-align: center;
            margin-top: 20px;
        }
        .forgot-password a {
            color: #1a5c45;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: color 0.3s;
        }
        .forgot-password a:hover {
            color: #0d3d2c;
            text-decoration: underline;
        }
        .location-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        @media (max-width: 768px) {
            .login-container {
                grid-template-columns: 1fr;
            }
            .login-left {
                padding: 40px 30px;
            }
            .login-right {
                padding: 40px 30px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side -->
        <div class="login-left">
            <div style="position: relative; z-index: 1;">
                <div class="mosque-icon">🕌</div>
                <h1>Masjid Raya<br>Siti Hajar Al-Madinah</h1>
                <div class="divider"></div>
                <p>Sistem Manajemen Masjid<br>Panel Administrator</p>
            </div>
        </div>

        <!-- Right Side -->
        <div class="login-right">
            <div class="login-header">
                <h2>Selamat Datang</h2>
                <p>Silakan login untuk mengakses panel admin</p>
            </div>

            <!-- Session Status -->
            @if(session('status'))
                <div class="alert alert-success">
                    ✅ {{ session('status') }}
                </div>
            @endif

            <!-- Location Error -->
            @if($errors->has('location'))
                <div class="alert alert-error">
                    <span>❌</span>
                    <div>
                        <strong>Lokasi Tidak Valid</strong><br>
                        <small>{{ $errors->first('location') }}</small>
                    </div>
                </div>
            @endif

            <!-- Location Status -->
            <div id="location-status" class="alert alert-info" style="display: none;">
                <span id="location-icon">📍</span>
                <span id="location-message">Mengambil lokasi Anda...</span>
            </div>

            <form method="POST" action="{{ route('login') }}" id="login-form">
                @csrf

                <!-- Hidden GPS Fields -->
                <input type="hidden" name="latitude" id="latitude">
                <input type="hidden" name="longitude" id="longitude">

                <!-- Email -->
                <div class="form-group">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" 
                           id="email" 
                           name="email" 
                           class="form-input" 
                           value="{{ old('email') }}" 
                           placeholder="admin@masjid.com"
                           required 
                           autofocus>
                    @error('email')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div class="form-group">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" 
                           id="password" 
                           name="password" 
                           class="form-input" 
                           placeholder="••••••••"
                           required>
                    @error('password')
                        <p style="color: #dc2626; font-size: 13px; margin-top: 6px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember Me -->
                <div class="form-checkbox">
                    <input type="checkbox" id="remember_me" name="remember">
                    <label for="remember_me">Ingat saya</label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="btn-login">
                    🔐 Masuk ke Dashboard
                </button>

                <!-- Forgot Password -->
                @if (Route::has('password.request'))
                    <div class="forgot-password">
                        <a href="{{ route('password.request') }}">Lupa password?</a>
                    </div>
                @endif
            </form>
        </div>
    </div>

    <script>
        // Koordinat masjid (ganti dengan koordinat masjid Anda)
        const MASJID_LAT = {{ config('masjid.latitude', -6.170038) }};
        const MASJID_LNG = {{ config('masjid.longitude', 106.831215) }};
        const RADIUS_METER = {{ config('masjid.radius_meter', 100) }};

        function calculateDistance(lat1, lon1, lat2, lon2) {
            const R = 6371000;
            const dLat = (lat2 - lat1) * Math.PI / 180;
            const dLon = (lon2 - lon1) * Math.PI / 180;
            const a = Math.sin(dLat/2) * Math.sin(dLat/2) +
                      Math.cos(lat1 * Math.PI / 180) * Math.cos(lat2 * Math.PI / 180) *
                      Math.sin(dLon/2) * Math.sin(dLon/2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1-a));
            return R * c;
        }

        function showLocationStatus(message, type = 'info', icon = '📍') {
            const statusDiv = document.getElementById('location-status');
            const messageSpan = document.getElementById('location-message');
            const iconSpan = document.getElementById('location-icon');
            
            statusDiv.style.display = 'flex';
            statusDiv.className = 'alert alert-' + type;
            messageSpan.textContent = message;
            iconSpan.textContent = icon;
        }

        function getLocation() {
            showLocationStatus('Mengambil lokasi Anda...', 'info', '📍');

            if (!navigator.geolocation) {
                showLocationStatus('Browser tidak mendukung GPS. Login tanpa validasi lokasi.', 'error', '⚠️');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                function(position) {
                    const userLat = position.coords.latitude;
                    const userLng = position.coords.longitude;
                    const distance = calculateDistance(MASJID_LAT, MASJID_LNG, userLat, userLng);

                    document.getElementById('latitude').value = userLat;
                    document.getElementById('longitude').value = userLng;

                    if (distance <= RADIUS_METER) {
                        showLocationStatus(`Lokasi valid (${distance.toFixed(0)}m dari masjid)`, 'success', '✅');
                    } else {
                        showLocationStatus(`Anda ${distance.toFixed(0)}m dari masjid (maks ${RADIUS_METER}m)`, 'error', '⚠️');
                    }
                },
                function(error) {
                    let message = 'Gagal mengambil lokasi. ';
                    if (error.code === error.PERMISSION_DENIED) {
                        message = 'Akses lokasi ditolak. Login tanpa validasi lokasi.';
                    }
                    showLocationStatus(message, 'error', '⚠️');
                }
            );
        }

        window.onload = function() {
            getLocation();
        };
    </script>
</body>
</html>
