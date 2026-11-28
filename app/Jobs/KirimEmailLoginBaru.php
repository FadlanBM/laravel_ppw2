<?php

namespace App\Jobs;

use App\Mail\LoginBaruMail;
use App\Models\User;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

/**
 * Tugas praktikum 3: dikirim setiap kali user login (bukan hanya user baru).
 */
class KirimEmailLoginBaru implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public User $user,
        public string $waktuLogin,
        public ?string $ipAddress,
    ) {}

    public function handle(): void
    {
        Mail::to($this->user->email)
            ->send(new LoginBaruMail($this->user, $this->waktuLogin, $this->ipAddress));
    }
}
