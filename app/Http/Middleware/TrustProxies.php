<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Illuminate\Http\Middleware\TrustProxies as Middleware;
use Illuminate\Http\Request;

/**
 * Le trafic arrive par le reverse proxy du VPS, puis par le conteneur du front : tous deux ont une
 * adresse privée. Un client qui atteint l'API directement a une adresse publique, et ses en-têtes sont
 * ignorés : il ne peut pas se faire passer pour un autre.
 */
final class TrustProxies extends Middleware
{
    /** @var list<string> */
    protected $proxies = ['PRIVATE_SUBNETS'];

    /**
     * `X-Forwarded-Host` n'est pas lu : les proxys le transmettent tel que le client l'envoie, et il
     * fixerait les adresses écrites dans les e-mails.
     *
     * @var int
     */
    protected $headers = Request::HEADER_X_FORWARDED_FOR | Request::HEADER_X_FORWARDED_PROTO;
}
