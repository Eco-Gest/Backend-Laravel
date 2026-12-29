<?php

declare(strict_types=1);

namespace App\Services\Exceptions;

/** Changement de mot de passe refusé (réponse au format « statut dans le corps », écart E-12). */
final class PasswordChangeException extends BusinessException {}
