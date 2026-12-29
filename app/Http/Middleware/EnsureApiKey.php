<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Config\Repository;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\HttpException;

/** Vérifie la clé applicative `X-API-KEY`, comparée à temps constant. */
final class EnsureApiKey
{
    public function __construct(
        private readonly Repository $config,
    ) {}

    /** @param Closure(Request): Response $next */
    public function handle(Request $request, Closure $next): Response
    {
        $expected = (string) $this->config->get('app.api_key');
        $given = (string) $request->header('X-API-KEY');

        if ($expected === '' || ! hash_equals($expected, $given)) {
            throw new HttpException(403, 'Access denied');
        }

        return $next($request);
    }
}
