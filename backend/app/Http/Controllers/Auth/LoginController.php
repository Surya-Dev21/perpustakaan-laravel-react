<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class LoginController extends Controller
{
    public function create()
    {
        return view('pages.auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Bersihkan sesi lama saat berganti akun/role (misal anggota -> admin setelah meminjam buku),
        // termasuk url.intended yang bisa mengarahkan admin kembali ke halaman pengguna.
        if (Auth::check()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            throw ValidationException::withMessages([
                'email' => 'Email atau password salah.',
            ]);
        }

        $request->session()->regenerate();

        return $this->redirectFor(Auth::user()->role);
    }

    protected function redirectFor(?string $role)
    {
        // Admin murni memakai panel admin, tanpa mode pengguna.
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $intended = session()->pull('url.intended');

        if (is_string($intended) && $intended !== '') {
            $path = parse_url($intended, PHP_URL_PATH) ?: '';

            if (! str_starts_with($path, '/admin')) {
                return redirect()->to($intended);
            }
        }

        return redirect()->route('beranda');
    }
}