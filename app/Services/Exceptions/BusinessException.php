<?php

declare(strict_types=1);

namespace App\Services\Exceptions;

use RuntimeException;

/**
 * Erreur métier. La couche métier ne connaît pas les codes HTTP : la correspondance est faite par
 * le gestionnaire d'exceptions (app/Exceptions/Handler.php).
 */
abstract class BusinessException extends RuntimeException {}
