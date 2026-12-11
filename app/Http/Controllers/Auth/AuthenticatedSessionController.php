<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Jemaat / User
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan halaman login Jemaat / User.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Memproses login Jemaat / User.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        /*
        |--------------------------------------------------------------------------
        | Admin tidak boleh login melalui halaman Jemaat
        |--------------------------------------------------------------------------
        */

        if ($user->role === 'admin') {
            Auth::guard('web')->logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return back()
                ->withErrors([
                    'email' => 'Akun administrator harus masuk melalui halaman Login Admin.',
                ])
                ->withInput($request->only('email'));
        }

        /*
        |--------------------------------------------------------------------------
        | Login berhasil sebagai Jemaat
        |--------------------------------------------------------------------------
        */

        return redirect()->route('dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | Login Admin
    |--------------------------------------------------------------------------
    */

    /**
     * Menampilkan halaman login Admin.
     */
    public function createAdmin(): View
    {
        return view('auth.admin-login');
    }

    /**
     * Memproses login Admin.
     */
    public function storeAdmin(Request $request): RedirectResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Validasi form
        |--------------------------------------------------------------------------
        */

        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        /*
        |--------------------------------------------------------------------------
        | Cari user berdasarkan email
        |--------------------------------------------------------------------------
        */

        $user = User::where('email', $credentials['email'])->first();

        /*
        |--------------------------------------------------------------------------
        | Periksa email dan password
        |--------------------------------------------------------------------------
        */

        if (
            !$user ||
            !Hash::check($credentials['password'], $user->password)
        ) {
            return back()
                ->withErrors([
                    'email' => 'Email atau password yang Anda masukkan salah.',
                ])
                ->withInput($request->only('email'));
        }

        /*
        |--------------------------------------------------------------------------
        | Pastikan akun adalah Admin
        |--------------------------------------------------------------------------
        */

        if ($user->role !== 'admin') {
            return back()
                ->withErrors([
                    'email' => 'Akun ini bukan akun administrator.',
                ])
                ->withInput($request->only('email'));
        }

        /*
        |--------------------------------------------------------------------------
        | Login Admin
        |--------------------------------------------------------------------------
        */

        Auth::login($user);

        $request->session()->regenerate();

        /*
        |--------------------------------------------------------------------------
        | Admin selalu diarahkan langsung ke Dashboard Admin
        |--------------------------------------------------------------------------
        */

        return redirect()->route('admin.dashboard');
    }


    /*
    |--------------------------------------------------------------------------
    | Logout
    |--------------------------------------------------------------------------
    */

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}