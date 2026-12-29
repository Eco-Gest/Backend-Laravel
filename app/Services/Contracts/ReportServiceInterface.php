<?php

declare(strict_types=1);

namespace App\Services\Contracts;

use App\Services\DTO\Input\SubmitReportInput;

interface ReportServiceInterface
{
    /** Envoie le signalement à l'équipe de modération ; rien n'est enregistré. */
    public function submit(SubmitReportInput $report): void;
}
