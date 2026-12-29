<?php

declare(strict_types=1);

namespace App\Exceptions;

use App\Services\Exceptions\BusinessException;
use App\Services\Exceptions\BusinessRuleException;
use App\Services\Exceptions\ConflictException;
use App\Services\Exceptions\ForbiddenException;
use App\Services\Exceptions\InvalidCredentialsException;
use App\Services\Exceptions\NotFoundException;
use App\Services\Exceptions\PasswordChangeException;
use Illuminate\Foundation\Exceptions\Handler as ExceptionHandler;
use Illuminate\Http\JsonResponse;
use Override;

/**
 * Conversion des exceptions métier en réponses HTTP (architecture §5.4). Les formats de réponse sont
 * ceux du contrat d'API : `{"error": "…"}`, ou un message générique quand l'exception n'en porte pas.
 */
final class Handler extends ExceptionHandler
{
    /** @var list<string> */
    protected $dontFlash = [
        'current_password',
        'password',
        'password_confirmation',
        'old_password',
        'new_password',
        'confirm_password',
    ];

    /** @var array<class-string<BusinessException>, array{int, string}> code HTTP, message par défaut */
    private const STATUSES = [
        NotFoundException::class => [404, 'Not Found'],
        ForbiddenException::class => [403, 'This action is unauthorized.'],
        ConflictException::class => [409, 'Conflict'],
        BusinessRuleException::class => [400, 'Bad Request'],
        InvalidCredentialsException::class => [400, 'Bad Request'],
    ];

    #[Override]
    public function register(): void
    {
        $this->renderable(fn(BusinessException $exception): JsonResponse => $this->renderBusinessException($exception));
    }

    private function renderBusinessException(BusinessException $exception): JsonResponse
    {
        $message = $exception->getMessage();
        if ($exception instanceof PasswordChangeException) {
            return new JsonResponse(['status' => 400, 'message' => $message, 'data' => []]);
        }

        [$status, $defaultMessage] = self::STATUSES[$exception::class] ?? [400, 'Bad Request'];
        if ($message === '' || $exception instanceof InvalidCredentialsException) {
            return new JsonResponse(['message' => $message === '' ? $defaultMessage : $message], $status);
        }

        return new JsonResponse(['error' => $message], $status);
    }
}
