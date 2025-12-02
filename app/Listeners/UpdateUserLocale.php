<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;

/**
 * Listener che aggiorna la lingua preferita dell’utente al momento del login.
 */
class UpdateUserLocale
{
    public function handle(Login $event): void
    {
        $user = $event->user;

        if (request()->has('locale')) {
            $locale = request()->input('locale');

            // Salva il locale nel profilo utente (DB)
            $user->update(['locale' => $locale]);

            // Salva un cookie valido 30 giorni
            Cookie::queue('locale', $locale, 60 * 24 * 30);

            // Log::info("Lingua impostata a '$locale' per l'utente ID {$user->id}");
        } else {
            // Log::info('UpdateUserLocale: nessun locale fornito nella richiesta.');
        }
    }
}

