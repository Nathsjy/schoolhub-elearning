<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    public function showAdminLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            $user = Auth::user();
            if ($user->hasRole('admin')) {
                return redirect()->route('admin.dashboard');
            }

            abort(403, 'Halaman masuk Administrator tidak dapat diakses oleh peran Guru atau Siswa.');
        }

        return view('auth.admin-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = 'user-login|'.Str::transliterate(Str::lower($request->input('email'))).'|'.$request->ip();

        $this->ensureIsNotRateLimited($throttleKey);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! $user->is_active || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi yang Anda masukkan salah, atau akun Anda sedang dinonaktifkan.',
            ]);
        }

        // Strict portal separation: Admin cannot log in through /login
        if ($user->hasRole('admin') || ! $user->hasAnyRole(['teacher', 'student'])) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Akun ini tidak dapat masuk melalui portal Guru dan Siswa. Silakan gunakan portal masuk Administrator.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return $this->redirectBasedOnRole($user);
    }

    public function adminLogin(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Alamat email Administrator wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $throttleKey = 'admin-login|'.Str::transliterate(Str::lower($request->input('email'))).'|'.$request->ip();

        $this->ensureIsNotRateLimited($throttleKey);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! $user->is_active || ! Hash::check($request->password, $user->password)) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Email atau kata sandi Administrator salah, atau akun dinonaktifkan.',
            ]);
        }

        // Strict portal separation: Only database-verified admin role allowed
        if (! $user->hasRole('admin')) {
            RateLimiter::hit($throttleKey);

            throw ValidationException::withMessages([
                'email' => 'Akses ditolak. Portal ini khusus untuk Administrator sekolah.',
            ]);
        }

        RateLimiter::clear($throttleKey);
        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $isAdmin = Auth::user()?->hasRole('admin') ?? false;

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route($isAdmin ? 'admin.login' : 'login')
            ->with('success', 'Anda telah berhasil keluar dari sistem.');
    }

    protected function ensureIsNotRateLimited(string $throttleKey): void
    {
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'email' => "Terlalu banyak percobaan masuk. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }
    }

    protected function redirectBasedOnRole(User $user): RedirectResponse
    {
        if ($user->hasRole('admin')) {
            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->hasRole('teacher')) {
            return redirect()->intended(route('teacher.dashboard'));
        }

        if ($user->hasRole('student')) {
            return redirect()->intended(route('student.dashboard'));
        }

        return redirect()->route('home');
    }
}
