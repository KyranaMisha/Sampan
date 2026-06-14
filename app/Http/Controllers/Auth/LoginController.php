<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    /**
     * Override: dipanggil otomatis oleh Laravel
     * setelah login berhasil divalidasi.
     *
     * Di sinilah kita cek role dan tentukan tujuan redirect.
     */
    protected function authenticated(Request $request, $user): RedirectResponse
    {
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }

        // Jika suatu saat ada role user biasa
        return redirect()->route('beranda');
    }

    /**
     * Override: redirect setelah logout.
     */
    protected function loggedOut(Request $request): RedirectResponse
    {
        return redirect()->route('login');
    }
}
