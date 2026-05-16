<?php

namespace App\Http\Requests\Auth;

use Illuminate\Auth\Events\Lockout;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
        ];
    }

    /**
     * Attempt to authenticate the request's credentials.
     *
     * @throws ValidationException
     */
    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();

        if (! Auth::attempt($this->only('email', 'password'), $this->boolean('remember'))) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        // Validasi lokasi GPS jika disediakan
        if ($this->has('latitude') && $this->has('longitude')) {
            $this->validateLocation();
        }

        RateLimiter::clear($this->throttleKey());
    }

    /**
     * Validasi lokasi GPS user
     *
     * @throws ValidationException
     */
    protected function validateLocation(): void
    {
        // Koordinat masjid (ganti dengan koordinat masjid Anda)
        $masjidLat = -6.170038;
        $masjidLng = 106.831215;
        $radiusMeter = 100;

        $userLat = $this->input('latitude');
        $userLng = $this->input('longitude');

        $distance = $this->calculateDistance($masjidLat, $masjidLng, $userLat, $userLng);

        if ($distance > $radiusMeter) {
            throw ValidationException::withMessages([
                'location' => 'Anda harus berada di area masjid (radius ' . $radiusMeter . ' meter). Jarak Anda: ' . round($distance, 2) . ' meter dari masjid.',
            ]);
        }

        // Simpan lokasi ke session
        session([
            'user_latitude' => $userLat,
            'user_longitude' => $userLng,
            'last_location_check' => now(),
        ]);
    }

    /**
     * Hitung jarak antara dua koordinat menggunakan formula Haversine
     */
    protected function calculateDistance($lat1, $lon1, $lat2, $lon2): float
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

    /**
     * Ensure the login request is not rate limited.
     *
     * @throws ValidationException
     */
    public function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout($this));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => trans('auth.throttle', [
                'seconds' => $seconds,
                'minutes' => ceil($seconds / 60),
            ]),
        ]);
    }

    /**
     * Get the rate limiting throttle key for the request.
     */
    public function throttleKey(): string
    {
        return Str::transliterate(Str::lower($this->string('email')).'|'.$this->ip());
    }
}
