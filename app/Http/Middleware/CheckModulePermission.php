<?php

namespace App\Http\Middleware;

use App\Models\ModulePermission;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckModulePermission
{
    /**
     * Middleware per controllare l’accesso alle funzionalità modulari
     * in base alla tabella module_permissions.
     * 
     * 
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  $module
     * @param  string  $function
     * @param  string  $config (default: 'false')
     */
    public function handle(Request $request, Closure $next, $module, $function, $config = 'false'): Response
    {
        $user = Auth::user();
        if (! $user) {
            abort(401, 'Unauthenticated');
        }

        // Superadmin bypassa il controllo permessi
        if($user->type === 1){
            return $next($request);
        }

        $userId = $user->id;

        $hasPermission = ModulePermission::where('module_code', $module)
            ->where('function_code', $function)
            ->where('is_configuration', filter_var($config, FILTER_VALIDATE_BOOLEAN))
            ->whereJsonContains('user_ids', $userId)
            ->exists();
        
        if (! $hasPermission) {
            abort(403, 'Access denied');
        }

        return $next($request);
    }
}
