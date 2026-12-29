<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\ServiceProvider;

final class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // Le contrat d'API renvoie les objets sans enveloppe `data`
        JsonResource::withoutWrapping();
    }
}
