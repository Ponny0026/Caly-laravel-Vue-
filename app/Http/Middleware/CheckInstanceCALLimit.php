<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class CheckInstanceCALLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        //Se l'utente è Superadmin bypassa il controllo
        if($user->type === 1){
            return $next($request);
        }

        // Legge il limite massimo di CAL dalla tabella instance_settings
        $maxCAL = (int) DB::table('instance_settings')
            ->where('key', 'max_cal')
            ->value('value') ?? 1;
        
        // Timeout in secodi (il valore tra parentesi indica i secondi dopo cui una sessione viene considerata inattiva)
        $timeoutTimestamp = now()->subSeconds(60)->timestamp;

        
        // Conta le sessioni attive escludendo i superadmin (type = 1)
        $activeSessions = DB::table('sessions')
            ->join('users', 'sessions.user_id', '=', 'users.id')
            ->where('sessions.last_activity', '>=', $timeoutTimestamp)
            ->where('users.type', '!=', 1)
            ->distinct('sessions.user_id')
            ->count();


        if ($activeSessions > $maxCAL) {
            Auth::logout();

            return redirect()->route('login')->withErrors([
                'cal' => __('translations.cal.limit'),
            ]);
        }

        return $next($request);
    }
}
