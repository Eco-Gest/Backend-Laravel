<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Lien de réinitialisation du mot de passe (jeton à usage unique). */
final class ResetPasswordMail extends Mailable
{
    /** @param array{email: string, token: string} $data */
    public function __construct(
        public readonly array $data,
    ) {}
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Ecogest mot de passe oublié ?');
    }
    public function content(): Content
    {
        return new Content(view: 'emails.resetPasswordNotAvailable', with: ['data' => $this->data]);
    }
}
