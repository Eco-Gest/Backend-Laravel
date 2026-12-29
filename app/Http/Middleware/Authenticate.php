<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;

/** Authentification par jeton : une requête API non authentifiée reçoit 401, sans redirection. */
final class Authenticate extends Middleware {}
