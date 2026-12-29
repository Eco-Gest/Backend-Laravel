<?php

declare(strict_types=1);

namespace App\Services\Exceptions;

/** Accès refusé à la ressource. Sans message, la réponse est générique. */
final class ForbiddenException extends BusinessException {}
