<?php

declare(strict_types=1);

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Foundation\Support\Providers\RouteServiceProvider as ServiceProvider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Route;
use Override;

final class RouteServiceProvider extends ServiceProvider
{
    /** Page d'accueil web (redirection des utilisateurs déjà connectés). */
    public const HOME = '/home';
    #[Override]
    public function boot(): void
    {
        RateLimiter::for('api', static fn(Request $request): Limit => Limit::perMinute(60)->by((string) ($request->user()?->getAuthIdentifier() ?? $request->ip())));
        // Images : un seul écran en affiche plusieurs, elles ont donc leur propre limite
        RateLimiter::for('images', static fn(Request $request): Limit => Limit::perMinute(600)->by((string) $request->ip()));

        // Connexion, inscription, mot de passe oublié : limite contre la force brute et l'envoi massif d'e-mails
        RateLimiter::for('auth', static fn(Request $request): Limit => Limit::perMinute(10)->by((string) $request->ip()));

        $this->routes(static function (): void {
            Route::middleware('api')
                ->prefix('api')
                ->group(base_path('routes/api.php'));

            Route::middleware('web')
                ->group(base_path('routes/web.php'));
        });
    }
}
