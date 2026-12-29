<?php

declare(strict_types=1);

namespace App\Services\Exceptions;

/** Ressource inexistante. Sans message, la réponse est générique. */
final class NotFoundException extends BusinessException {}
