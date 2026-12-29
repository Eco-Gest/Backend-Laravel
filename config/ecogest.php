<?php

declare(strict_types=1);

// Paramètres métier d'EcoGest (docs/claude-tasks/conventions-php.md §11)
return [
    // Destinataire des signalements de publications
    'report_email' => env('REPORT_EMAIL', 'report@ecogest.dev'),
];
