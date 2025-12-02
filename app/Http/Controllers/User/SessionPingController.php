<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SessionPingController extends Controller
{
    /**
     * Aggiorna l'attività della sessione corrente per mantenerla viva (CAL).
     */
    public function update()
    {DB::table('sessions')
            ->where('id', session()->getId())
            ->update(['last_activity' => now()->timestamp]);

        return response()->json(['status' => 'ok']);
    }
}
