<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Gebruikersmodel & guard
    |--------------------------------------------------------------------------
    */

    'user_model' => env('AUTH_USER_MODEL', 'App\\Models\\User'),

    'guard' => 'web',

    /*
    |--------------------------------------------------------------------------
    | Authenticatiemodus
    |--------------------------------------------------------------------------
    |
    | 'session' = cookie/sessie-gebaseerd (Sanctum stateful SPA, HttpOnly +
    | CSRF) — de veilige default voor first-party browser-SPA's.
    | 'token'   = Sanctum personal access tokens (Bearer) — voor mobiel,
    | third-party of cross-domain clients.
    |
    */

    'mode' => env('AUTH_MODE', 'session'),

    /*
    |--------------------------------------------------------------------------
    | Branding
    |--------------------------------------------------------------------------
    |
    | Naam van de applicatie zoals getoond in mail-onderwerpen, -teksten en de
    | meegeleverde blade-templates. Stel per project in via AUTH_APP_NAME.
    |
    */

    'app_name' => env('AUTH_APP_NAME', env('APP_NAME', 'App')),

    /*
    |--------------------------------------------------------------------------
    | Frontend-URL
    |--------------------------------------------------------------------------
    |
    | Basis-URL van de frontend waar verificatie-, e-mailwijzigings- en
    | wachtwoordresetlinks naartoe wijzen.
    |
    */

    'frontend_url' => env('FRONTEND_URL', env('APP_URL', 'http://localhost')),

    /*
    |--------------------------------------------------------------------------
    | Routes
    |--------------------------------------------------------------------------
    |
    | Prefix en middleware-groep waaronder de auth-routes worden geregistreerd.
    |
    */

    'route_prefix' => env('AUTH_ROUTE_PREFIX', 'api'),

    'route_middleware' => ['api'],

    /*
    |--------------------------------------------------------------------------
    | Token-geldigheidsduur (in minuten)
    |--------------------------------------------------------------------------
    */

    'token_ttl' => [
        'email_verification' => 60 * 24, // 24 uur
        'email_change'       => 60,      // 1 uur
        'password_reset'     => 60,      // 1 uur
        'magic_link'         => 15,      // 15 minuten
    ],

    /*
    |--------------------------------------------------------------------------
    | Eager-load relaties op auth-responses
    |--------------------------------------------------------------------------
    |
    | Relaties die met de gebruiker worden meegeladen in auth-responses
    | (register/login/me/profiel). PROJECTSPECIFIEK: standaard leeg; het
    | host-project vult dit in.
    |
    */

    'user_with' => [],

    /*
    |--------------------------------------------------------------------------
    | User-resource
    |--------------------------------------------------------------------------
    |
    | Optionele JsonResource-klasse die de user-payload in auth-responses vormt
    | (me/login/register/passkey). Null = het kale model (met casts/appends).
    | Zet dit om bv. rollen of berekende velden mee te sturen.
    |
    */

    'user_resource' => null,

    /*
    |--------------------------------------------------------------------------
    | Features (route-vlaggen)
    |--------------------------------------------------------------------------
    |
    | Bepaalt welke optionele routes worden geregistreerd. Core (login, logout,
    | me, profiel, wachtwoord wijzigen, wachtwoordherstel) staat altijd aan.
    | Zet features uit die een project niet gebruikt.
    |
    */

    'features' => [
        'registration'       => true,
        'email_verification' => true,
        'email_change'       => true,
        'avatar'             => true,
        'preferences'        => true,
        'passkeys'           => true,
        'magic_link'         => false,   // passwordless login via e-maillink (opt-in)
        'impersonation'      => false,   // inloggen-als (opt-in)
    ],

    /*
    |--------------------------------------------------------------------------
    | Impersonatie-autorisatie
    |--------------------------------------------------------------------------
    |
    | Gate-ability die bepaalt wie mag impersoneren (krijgt de doel-user als
    | argument). Null = geen extra check (gebruik dan eigen middleware/gate).
    |
    */

    'impersonate_ability' => null,

    /*
    |--------------------------------------------------------------------------
    | Extra validatieregels
    |--------------------------------------------------------------------------
    |
    | Aanvullende regels bovenop de generieke auth-velden bij registratie en
    | profiel bijwerken. PROJECTSPECIFIEK: standaard leeg. De bijbehorende
    | velden moeten op het User-model fillable zijn.
    |
    */

    'register_rules' => [],

    'profiel_rules' => [],


    /*
    |--------------------------------------------------------------------------
    | Rate limiting (publieke routes)
    |--------------------------------------------------------------------------
    |
    | Pogingen per minuut. 'per_account' telt per e-mailadres + IP (bruteforce op
    | één account), 'per_ip' telt per IP over alle accounts (wachtwoord-spray).
    | Geldt voor login, wachtwoord-vergeten/-resetten, register, passkey-login en
    | magic-link. 'per_email_uur' telt per e-mailadres over alle IP's heen. Zet een
    | waarde op 0 om die limiet uit te schakelen.
    |
    */

    'rate_limits' => [
        'per_account' => (int) env('AUTH_THROTTLE_PER_ACCOUNT', 5),
        'per_ip'      => (int) env('AUTH_THROTTLE_PER_IP', 30),
        // Per e-mailadres, ongeacht het IP: vangt een aanval vanaf veel IP's op één account.
        // Per uur. Passkey-login heeft hier geen last van.
        'per_email_uur' => (int) env('AUTH_THROTTLE_PER_EMAIL_HOUR', 20),
    ],

];
