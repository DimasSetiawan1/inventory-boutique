<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Session::has('user_id')) {
            return redirect('/dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $throttleKey = Str::transliterate(Str::lower($request->input('username')) . '|' . $request->ip());

        // Cek apakah akun / IP sedang dikunci karena terlalu banyak percobaan login gagal
        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);
            $minutes = ceil($seconds / 60);
            return back()->with('error', "Terlalu banyak percobaan login gagal! Akses diblokir selama {$minutes} menit demi keamanan.");
        }

        $user = DB::table('users')
            ->where('username', $request->username)
            ->first();

        if ($user) {
            $passwordMatches = password_verify($request->password, $user->password)
                               || (md5($request->password) === $user->password)
                               || ($request->password === $user->password);

            if ($passwordMatches) {
                // Auto-upgrade password lama (MD5 / plain) menjadi Bcrypt yang aman
                if (!password_verify($request->password, $user->password)) {
                    DB::table('users')->where('id', $user->id)->update([
                        'password' => password_hash($request->password, PASSWORD_BCRYPT),
                        'updated_at' => now()
                    ]);
                }

                // Bersihkan riwayat percobaan login setelah sukses
                RateLimiter::clear($throttleKey);

                // Regenerate session ID untuk mencegah Session Fixation attack
                $request->session()->regenerate();

                Session::put('user_id', $user->id);
                Session::put('user_name', $user->name);
                Session::put('user_photo', $user->photo ?? null);

                return redirect('/dashboard');
            }
        }

        // Catat kegagalan login (Kunci selama 5 menit / 300 detik jika mencapai batas)
        RateLimiter::hit($throttleKey, 300);

        return back()->with('error', 'Username atau password salah!');
    }

    public function logout(Request $request)
    {
        Session::flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
