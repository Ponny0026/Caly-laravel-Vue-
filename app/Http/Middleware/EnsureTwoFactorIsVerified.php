<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureTwoFactorIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        // Se c'è la variabile di sessione che indica 2FA ancora da completare
        if (session()->has('2fa:user:id')) {
            // Disconnetti l'utente temporaneamente
            Auth::logout();

            // Eventualmente puoi reindirizzare a una pagina di verifica 2FA
            return redirect()->route('two-factor.login');
        }

        return $next($request);
    }
}

