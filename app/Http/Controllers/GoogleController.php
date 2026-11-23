<?php

namespace App\Http\Controllers;

use App\Jobs\KirimEmailLoginBaru;
use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    /**
     * 1) Arahkan user ke halaman login Google.
     *
     * Tugas praktikum 2: parameter `hd` membatasi pemilih akun ke domain kampus.
     */
    public function redirect()
    {
        $driver = Socialite::driver('google');

        $params = ['prompt' => 'select_account'];
        $hd = config('services.google.allowed_hd');
        if (! empty($hd)) {
            $params['hd'] = $hd;
        }

        return $driver->with($params)->redirect();
    }

    /**
     * 2) Google mengembalikan user ke sini setelah login berhasil.
     */
    public function callback(Request $request)
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (\Throwable $e) {
            return redirect()->route('login')
                ->with('error', 'Login dengan Google gagal atau dibatalkan. Silakan coba lagi.');
        }

        $email = (string) $googleUser->getEmail();
        $hd = config('services.google.allowed_hd');

        // Tugas praktikum 2: tolak akun di luar domain kampus.
        if (! empty($hd) && ! str_ends_with(Str::lower($email), '@'.Str::lower($hd))) {
            return redirect()->route('login')
                ->with('error', 'Akun harus memakai email kampus @'.$hd.'.');
        }

        // 3) Cari user berdasarkan google_id, atau email (jika dulu daftar manual).
        $user = User::where('google_id', $googleUser->getId())
            ->orWhere('email', $email)
            ->first();

        $userBaru = false;

        if (! $user) {
            // 4a) Belum terdaftar -> buat akun baru.
            $user = User::create([
                'name' => $googleUser->getName() ?: Str::before($email, '@'),
                'email' => $email,
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
                'email_verified_at' => now(),
            ]);
            $userBaru = true;
        } else {
            // 4b) Sudah terdaftar -> perbarui data Google-nya.
            $user->update([
                'google_id' => $googleUser->getId(),
                'avatar' => $googleUser->getAvatar(),
            ]);
        }

        // 5) Login-kan user ke aplikasi Laravel.
        Auth::login($user, remember: true);
        $request->session()->regenerate();

        // 6) Khusus user baru: email selamat datang + notifikasi admin (lewat queue).
        if ($userBaru) {
            KirimEmailSelamatDatang::dispatch($user);

            $admin = User::where('level', 'admin')->first();
            $admin?->notify(new UserBaruNotification($user));
        }

        // Tugas praktikum 3: email peringatan login SETIAP KALI login.
        KirimEmailLoginBaru::dispatch($user, now()->format('d-m-Y H:i:s'), $request->ip());

        return redirect()->intended(route('dashboard'))
            ->with('success', 'Selamat datang, '.$user->name.'!');
    }
}
