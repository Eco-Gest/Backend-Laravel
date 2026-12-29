<?php

declare(strict_types=1);

namespace App\Services;

use App\Services\Contracts\Gateways\MailerInterface;
use App\Services\Contracts\ReportServiceInterface;
use App\Services\DTO\Input\SubmitReportInput;
use Override;

final class ReportService implements ReportServiceInterface
{
    public function __construct(
        private readonly MailerInterface $mailer,
    ) {}

    #[Override]
    public function submit(SubmitReportInput $report): void
    {
        $this->mailer->sendReport($report);
    }
}
