<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tugas praktikum 3: email yang dikirim SETIAP KALI user login,
 * memuat waktu login dan alamat IP.
 */
class LoginBaruMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public User $user,
        public string $waktuLogin,
        public ?string $ipAddress,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'Login Baru Terdeteksi di '.config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.login_baru',
            with: [
                'user' => $this->user,
                'waktuLogin' => $this->waktuLogin,
                'ipAddress' => $this->ipAddress,
            ],
        );
    }
}
