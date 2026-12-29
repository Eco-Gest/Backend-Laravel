<?php

declare(strict_types=1);

namespace App\Infrastructure\Mail;

use App\Mail\ReportMail;
use App\Mail\ResetPasswordMail;
use App\Services\Contracts\Gateways\MailerInterface;
use App\Services\DTO\Input\SubmitReportInput;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Contracts\Mail\Factory;
use Override;

final class LaravelMailer implements MailerInterface
{
    public function __construct(
        private readonly Factory $mail,
        private readonly Repository $config,
    ) {}

    #[Override]
    public function sendPasswordReset(string $email, string $token): void
    {
        $this->mail->mailer()->to($email)->send(new ResetPasswordMail(['email' => $email, 'token' => $token]));
    }

    #[Override]
    public function sendReport(SubmitReportInput $report): void
    {
        $this->mail->mailer()
            ->to((string) $this->config->get('ecogest.report_email'))
            ->send(new ReportMail($report->toMailData()));
    }
}
