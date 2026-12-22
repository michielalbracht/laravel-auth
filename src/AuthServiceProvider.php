<?php

namespace AlbrachtSystems\Auth;

use AlbrachtSystems\Auth\Actions\StorePasskey;
use AlbrachtSystems\Auth\Actions\VerifyPasskey;
use AlbrachtSystems\Auth\Http\Middleware\EmailGeverifieerd;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Passkeys\Actions\StorePasskey as BaseStorePasskey;
use Laravel\Passkeys\Actions\VerifyPasskey as BaseVerifyPasskey;
use Laravel\Passkeys\Passkeys;

class AuthServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/auth-module.php', 'auth-module');

        // Passkey-routes van het laravel/passkeys-pakket negeren: deze module
        // levert eigen, op de SPA afgestemde passkey-endpoints.
        Passkeys::ignoreRoutes();

        // Eigen passkey-actions met subdomein-ondersteuning injecteren.
        $this->app->bind(BaseStorePasskey::class, StorePasskey::class);
        $this->app->bind(BaseVerifyPasskey::class, VerifyPasskey::class);
    }

    public function boot(Router $router): void
    {
        $this->registreerRateLimiter();

        $this->loadRoutesFrom(__DIR__ . '/../routes/auth.php');
        $this->loadViewsFrom(__DIR__ . '/../resources/views', 'auth-module');

        $router->aliasMiddleware('email.geverifieerd', EmailGeverifieerd::class);

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/auth-module.php' => config_path('auth-module.php'),
            ], 'auth-module-config');

            $this->publishes([
                __DIR__ . '/../resources/views' => resource_path('views/vendor/auth-module'),
            ], 'auth-module-views');

            $this->publishesMigrations([
                __DIR__ . '/../database/migrations' => database_path('migrations'),
            ], 'auth-module-migrations');
        }
    }

    // Eén limiter ('auth-module') voor alle publieke routes: per e-mail+IP en per IP.
    private function registreerRateLimiter(): void
    {
        RateLimiter::for('auth-module', function (Request $request) {
            $perAccount = (int) config('auth-module.rate_limits.per_account', 5);
            $perIp = (int) config('auth-module.rate_limits.per_ip', 30);
            $email = mb_strtolower(trim((string) $request->input('email', '')));

            $antwoord = fn (Request $r, array $headers) => response()->json([
                'message' => 'Te veel pogingen. Probeer het over ' . ($headers['Retry-After'] ?? 60) . ' seconden opnieuw.',
            ], 429, $headers);

            $limieten = [];
            if ($perIp > 0) {
                $limieten[] = Limit::perMinute($perIp)->by('ip|' . $request->ip())->response($antwoord);
            }
            // Zonder e-mailadres in de request (passkey-opties) valt alleen de IP-limiet te tellen.
            if ($perAccount > 0 && $email !== '') {
                $limieten[] = Limit::perMinute($perAccount)->by('account|' . $email . '|' . $request->ip())->response($antwoord);
            }

            return $limieten ?: Limit::none();
        });
    }
}
