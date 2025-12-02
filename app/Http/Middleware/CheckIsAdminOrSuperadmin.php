<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckIsAdminOrSuperadmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !in_array($user->type, [1, 2])) {
            // Puoi anche fare redirect a una view con un messaggio
            abort(403, 'Accesso negato: non hai i permessi per accedere a questa pagina.');
        }

        return $next($request);
    }
}
