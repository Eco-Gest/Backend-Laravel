<?php

declare(strict_types=1);

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Signalement d'une publication, envoyé à l'équipe de modération. */
final class ReportMail extends Mailable
{
    /** @param array{ID: int|string, title: string, authorID: int|string, result: string, content?: string|null} $report */
    public function __construct(
        public readonly array $report,
    ) {}
    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Ecogest : vous avez un nouveau signalement');
    }
    public function content(): Content
    {
        return new Content(view: 'emails.report', with: ['report' => $this->report]);
    }
}
