<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/admin';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Override: field login bisa 'email' atau 'username'.
     * Deteksi otomatis dari input.
     */
    public function username()
    {
        $login = request()->input('login');

        // Kalau input mengandung @, anggap email. Selain itu, username.
        if (filter_var($login, FILTER_VALIDATE_EMAIL)) {
            $field = 'email';
        } else {
            $field = 'username';
        }

        // Merge ke request supaya AuthenticatesUsers bisa pakai
        request()->merge([$field => $login]);

        return $field;
    }

    /**
     * Override validasi — pakai 'login' bukan 'email'.
     */
    protected function validateLogin(Request $request)
    {
        $request->validate([
            'login'    => 'required|string',
            'password' => 'required|string',
        ], [
            'login.required'    => 'Email atau username wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);
    }

    /**
     * Override: redirect sesuai role setelah login berhasil.
     */
    protected function authenticated(Request $request, $user)
    {
        if ($user->isPetugas()) {
            return redirect()->route('petugas.boarding');
        }

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Role user biasa
        return redirect('/');
    }

    /**
     * Override: setelah logout, redirect ke beranda.
     */
    protected function loggedOut(Request $request)
    {
        return redirect()->route('beranda');
    }
}
