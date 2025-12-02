<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class PruneStaleSessions extends Command
{
    protected $signature = 'session:prune-cal';
    protected $description = 'Removes inactive sessions (e.g. older than 60 seconds - value configured inside the command).';

    public function handle()
    {
        // Calcola il timestamp oltre il quale una sessione è considerata "inattiva"
            // In questo caso: tutte le sessioni più vecchie di 60 secondi
        $timeout = now()->subSeconds(60)->timestamp;

        // Cancella dalla tabella 'sessions' tutte le righe con last_activity < timeout
        $deleted = DB::table('sessions')
            ->where('last_activity', '<', $timeout)
            ->delete();

        // Messaggio di conferma a terminale con il numero di sessioni eliminate
        $this->info("Pulite $deleted sessioni CAL inattive (timeout 60s).");
    }
}
