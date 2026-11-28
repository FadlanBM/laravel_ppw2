<?php

namespace App\Mail;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

/**
 * Tugas praktikum 5: versi Markdown dari email selamat datang,
 * dipakai untuk membandingkan tampilan dengan versi Blade.
 */
class SelamatDatangMarkdownMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public User $user) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: '[Markdown] Selamat Datang di '.config('app.name'),
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'emails.selamat_datang_markdown',
            with: [
                'user' => $this->user,
            ],
        );
    }
}
