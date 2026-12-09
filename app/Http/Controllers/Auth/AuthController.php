<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'login' => ['required', 'string', 'max:150'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'login.required' => 'Username atau email wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $loginInput = trim($credentials['login']);
        $throttleKey = Str::transliterate(Str::lower($loginInput) . '|' . $request->ip());
        $maxAttempts = (int) config('arsip.max_login_attempts', 5);
        $decaySeconds = (int) config('arsip.login_decay_seconds', 60);

        if (RateLimiter::tooManyAttempts($throttleKey, $maxAttempts)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => "Terlalu banyak percobaan login gagal. Coba lagi dalam {$seconds} detik.",
                ]);
        }

        $user = User::query()
            ->where('username', $loginInput)
            ->orWhere('email', $loginInput)
            ->first();

        // Always perform a password hash verification step to reduce timing discrepancies.
        $dummyHash = '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi';
        $passwordValid = $user
            ? Hash::check($credentials['password'], $user->password)
            : (Hash::check($credentials['password'], $dummyHash) && false);

        if (! $user || ! $passwordValid) {
            RateLimiter::hit($throttleKey, $decaySeconds);

            return back()
                ->withInput($request->only('login', 'remember'))
                ->withErrors([
                    'login' => 'Username/email atau kata sandi yang Anda masukkan salah.',
                ]);
        }

        if ($user->isPending()) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors([
                    'login' => 'Akun Anda masih menunggu persetujuan Admin sebelum dapat masuk ke sistem.',
                ]);
        }

        if (! $user->isActive()) {
            return back()
                ->withInput($request->only('login'))
                ->withErrors([
                    'login' => 'Akun Anda berstatus nonaktif. Silakan hubungi Administrator.',
                ]);
        }

        RateLimiter::clear($throttleKey);

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->saveQuietly();

        ActivityLogger::log(
            'login',
            'auth',
            'Pengguna "' . $user->username . '" berhasil masuk ke sistem.',
            $user->id,
            $user->id
        );

        return redirect()->intended(route('dashboard'));
    }

    public function showRegister(): View|RedirectResponse
    {
        $registrationOpen = Pengaturan::getValue('registrasi_terbuka', '1') === '1';

        return view('auth.register', compact('registrationOpen'));
    }

    public function register(Request $request): RedirectResponse
    {
        if (Pengaturan::getValue('registrasi_terbuka', '1') !== '1') {
            return redirect()->route('login')->withErrors([
                'login' => 'Pendaftaran akun mandiri sedang ditutup oleh Administrator.',
            ]);
        }

        $throttleKey = 'register|' . $request->ip();
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            return back()
                ->withInput($request->except(['password', 'password_confirmation']))
                ->withErrors([
                    'username' => "Terlalu banyak permintaan pendaftaran. Coba lagi dalam {$seconds} detik.",
                ]);
        }
        RateLimiter::hit($throttleKey, 600);

        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:120'],
            'username' => ['required', 'string', 'min:4', 'max:60', 'alpha_dash', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'jabatan' => ['nullable', 'string', 'max:100'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'username.unique' => 'Username sudah terdaftar.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $requireApproval = Pengaturan::getValue('wajib_persetujuan_admin', '1') === '1';

        $user = new User([
            'name' => trim($validated['name']),
            'username' => Str::lower(trim($validated['username'])),
            'email' => Str::lower(trim($validated['email'])),
            'jabatan' => isset($validated['jabatan']) ? trim($validated['jabatan']) : null,
            'password' => Hash::make($validated['password']),
        ]);
        $user->role = User::ROLE_USER;
        $user->status = $requireApproval ? User::STATUS_PENDING : User::STATUS_ACTIVE;
        $user->approved_at = $requireApproval ? null : now();
        $user->save();

        ActivityLogger::log(
            'register',
            'auth',
            'Pendaftaran akun baru "' . $user->username . '" (' . ($requireApproval ? 'menunggu persetujuan admin' : 'otomatis aktif') . ').',
            $user->id,
            $user->id
        );

        $message = $requireApproval
            ? 'Pendaftaran berhasil dikirim! Akun Anda menunggu persetujuan Admin sebelum dapat digunakan untuk login.'
            : 'Pendaftaran berhasil! Silakan masuk menggunakan username dan kata sandi Anda.';

        return redirect()->route('login')->with('status', $message);
    }

    public function logout(Request $request): RedirectResponse
    {
        $user = $request->user();
        if ($user) {
            ActivityLogger::log(
                'logout',
                'auth',
                'Pengguna "' . $user->username . '" keluar dari sistem.',
                $user->id,
                $user->id
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'Anda telah keluar dari sistem dengan aman.');
    }
}
