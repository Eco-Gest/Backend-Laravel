<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;

abstract class Controller extends BaseController
{
    /** Identifiant de l'utilisateur authentifié par le jeton Sanctum. */
    protected function actorId(Request $request): int
    {
        return (int) $request->user()?->getAuthIdentifier();
    }
}
