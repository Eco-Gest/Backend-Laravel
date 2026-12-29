<?php

declare(strict_types=1);

namespace App\Services\Contracts\Gateways;

use App\Services\DTO\Input\SubmitReportInput;

interface MailerInterface
{
    public function sendPasswordReset(string $email, string $token): void;

    public function sendReport(SubmitReportInput $report): void;
}
