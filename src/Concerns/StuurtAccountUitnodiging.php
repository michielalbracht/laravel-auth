<?php

namespace AlbrachtSystems\Auth\Concerns;

use AlbrachtSystems\Auth\Mail\AccountUitnodigingMail;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

/**
 * Verstuurt een uitnodiging waarmee een gebruiker zonder wachtwoord (bv. net
 * door een beheerder aangemaakt) er zelf één instelt via een tijdelijke link.
 * Hergebruikt bewust dezelfde `password_reset_tokens`-tabel en het
 * `/wachtwoord-resetten`-endpoint als wachtwoordherstel: functioneel is het
 * dezelfde actie ("stel een nieuw wachtwoord in via een geldige link"), enkel
 * de aanleiding en e-mailtekst verschillen.
 */
trait StuurtAccountUitnodiging
{
    protected function stuurAccountUitnodiging(Model $user): void
    {
        DB::table('password_reset_tokens')->where('email', $user->email)->delete();

        $token = Str::random(64);
        DB::table('password_reset_tokens')->insert([
            'email'      => $user->email,
            'token'      => Hash::make($token),
            'created_at' => now(),
        ]);

        $instelUrl = rtrim(config('auth-module.frontend_url'), '/')
            . '/wachtwoord-resetten?token=' . $token . '&email=' . urlencode($user->email);

        Mail::to($user->email)->send(new AccountUitnodigingMail($instelUrl, $user->name));
    }
}
