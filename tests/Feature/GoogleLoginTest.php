<?php

namespace Tests\Feature;

use App\Jobs\KirimEmailLoginBaru;
use App\Jobs\KirimEmailSelamatDatang;
use App\Models\User;
use App\Notifications\UserBaruNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Queue;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_baru_bisa_login_dengan_google(): void
    {
        Queue::fake();
        Notification::fake();

        $admin = User::factory()->create(['level' => 'admin']);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => '1234567890',
            'name' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@mail.ugm.ac.id',
            'avatar' => 'https://example.com/a.png',
        ]));

        $this->get('/auth/google/callback')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'mahasiswa@mail.ugm.ac.id',
            'google_id' => '1234567890',
        ]);

        // User baru: email selamat datang + notifikasi admin.
        Queue::assertPushed(KirimEmailSelamatDatang::class);
        Notification::assertSentTo($admin, UserBaruNotification::class);

        // Tugas 3: email peringatan login dikirim setiap login.
        Queue::assertPushed(KirimEmailLoginBaru::class);
    }

    public function test_email_di_luar_domain_kampus_ditolak(): void
    {
        config(['services.google.allowed_hd' => 'mail.ugm.ac.id']);

        Socialite::fake('google', (new SocialiteUser)->map([
            'id' => '999',
            'name' => 'Orang Luar',
            'email' => 'orang@gmail.com',
            'avatar' => null,
        ]));

        $this->get('/auth/google/callback')->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'orang@gmail.com']);
    }

    public function test_halaman_dashboard_wajib_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }
}
