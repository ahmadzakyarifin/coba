<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Tampilkan halaman login.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle login: blokir akun inactive, catat last_login_at & log.
     */
    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = \App\Models\User::where('email', $credentials['email'])->first();

        if ($user && ! $user->is_active) {
            ActivityLogger::log('admin_login_failed', 'auth', "Login ditolak (akun nonaktif): {$user->email}");
            throw ValidationException::withMessages([
                'email' => 'Akun Anda dinonaktifkan. Hubungi Super Admin.',
            ]);
        }

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            ActivityLogger::log('admin_login_failed', 'auth', "Login gagal untuk: {$credentials['email']}");
            throw ValidationException::withMessages([
                'email' => trans('auth.failed'),
            ]);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        $user->forceFill(['last_login_at' => now()])->save();

        ActivityLogger::log('admin_login_success', 'auth', "Login berhasil: {$user->email}");

        return redirect()->intended(route('admin.dashboard'));
    }

    /**
     * Logout.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
