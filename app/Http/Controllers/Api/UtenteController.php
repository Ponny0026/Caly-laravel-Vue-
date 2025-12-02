<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\SendNewPassword;

class UtenteController extends Controller
{
    // Prendo la mail dal file .env in modo da poterla usare in qualsiasi altro controller (è stato configurato nel file config/app.php)
   protected $superadminEmail;
   
   public function __construct()
   {
       $this->superadminEmail = config('app.superadmin_email'); // salvata in config/app.php
   }

    public function getUsers()
    {
        sleep(45); // SOLO PER TEST

        return User::select('*')
            ->where('email', '!=', $this->superadminEmail)
            ->orderBy('created_at', 'desc')
            ->get();
    }

    // VECCHIA FUNZIONE DA ELIMINARE IN FUTURO Faccio Update degli utenti bloccati
    public function updateDisabled(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'is_blocked' => 'required|in:0,1' 
        ]);

        $user->is_blocked = $request->input('is_blocked');
        $user->save();

        // Se è stato riabilitato deve resettare anche il rate limiter
        if ($user->is_blocked == 0) {
            $throttleKey = Str::lower($user->email);
            RateLimiter::clear($throttleKey);
        }

        return response()->json(['message' => true]);
    }

    // ================================
    // funzione per eliminare un utente
    // ================================
    public function deleteUser($id)
    {
        $user = User::findOrFail($id);

        // Protezione backand per evitare modifiche all'utente di SVILUPPO
        if($user->isSystemAccount()){
            return response()->json(['error'=>'Eliminazione non consentita per questo utente.'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'Utente eliminato con successo']);
    }

    // ================================
    // Funzione per aggiornare lo stato dell'utente (attivo, disabilitato o bloccato)
    // ================================
    public function setUserStatus(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        // Protezione backand per evitare modifiche di ruolo all'utente 
        if ($user->isSystemAccount()) {
            return response()->json(['error' => 'Modifica non consentita per questo utente.'], 403);
        }

        $validated = $request->validate([
            'active' => 'required|in:0,1',
            'is_blocked' => 'required|in:0,1'
        ]);
    
        // Log::info('Dati validati:', $validated);
    
        $user->forceFill([
            'active' => $validated['active'],
            'is_blocked' => $validated['is_blocked'],
        ])->save();
    
        if ($user->is_blocked == 0) {
            $throttleKey = Str::lower($user->email);
            RateLimiter::clear($throttleKey);
        }
    
        return response()->json(['message' => 'Stato utente aggiornato con successo']);
    }

    // ================================
    // funzione per aggiornare i dati del utente
    // ================================
    public function updateUserData(Request $request, $id)
    {
        $user = User::findOrFail($id);

        // Protezione backand per evitare modifiche all'utente di SVILUPPO
        if ($user->isSystemAccount()) {
            return response()->json(['error' => 'Modifica non consentita per questo utente.'], 403);
        }

        $validated = $request->validate([
            'email' => 'required|email',
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'telephone_mobile' => 'nullable|string|max:50',
            'type' => 'required|in:1,2,3', // 1=Superadmin, 2=Admin, 3=Utente
        ]);

        $user->update($validated);

        return response()->json($user); // Ti ritorna i dati aggiornati
    }

    // ================================
    // Funzione per creare un nuovo utente
    // ================================
    public function createUser(Request $request)
    {
        $validated = $request->validate([
            'email' => 'required|email|unique:users,email',
            'name' => 'required|string|max:255',
            'lastname' => 'required|string|max:255',
            'telephone' => 'nullable|string|max:50',
            'telephone_mobile' => 'nullable|string|max:50',
            'type' => 'required|in:1,2,3',
        ]);
                // Genera la password PRIMA della creazione
        $plainPassword = Str::random(8);
        $validated['password'] = bcrypt($plainPassword);
    
        // Valori predefiniti
        $validated['active'] = 1;
        $validated['is_blocked'] = 0;
        $validated['must_change_password'] = 1; // L'utente deve cambiare la password al primo accesso flag in database
    
        // Ora puoi creare l’utente
        $user = User::create($validated);

        // Invia la mail in maniera dinamica a seconda di quello che è specificato nel file .env in MAIL_PROVIDER
        try {
            (new SendNewPassword($user, $plainPassword, 'creation'))->send();
        } catch (\Throwable $e) {
            Log::error('Errore invio password con Microsoft Graph: ' . $e->getMessage());
        }
            
        return response()->json($user, 201);
    }


    // ================================
    // Funzione per fare la modifica della password. 
    // ================================
    public function updatePassword(Request $request)
    {
        $request->validate([
            'password' => ['required', 'confirmed', 'min:8'],
        ]);
    
        /** @var \App\Models\User $user */
        $user = Auth::user();
        $user->password = bcrypt($request->password);
        $user->must_change_password = false;
        $user->save();
    
        return response()->json(['success' => true]);
    }    
    
    // ================================
    // Funzione per recupare il singolo record che è stato aggiornato
    // ================================
    public function getSingleUser($id)
    {
        // sleep(5); // SOLO PER TEST LOADER
        return User::findOrFail($id);
    }

    // ================================
    // Funzione per generare la password random e inviarla via Microsoft Graph
    // ================================
    public function resetPassword(User $user)
    {
        // Protezione backand per il reset della password all'utente di SVILUPPO
        if ($user->isSystemAccount()){
            return response()->json(['error' => 'Reset della password non consentito per questo utente.'], 403);
        }

        // Genera nuova password
        $plainPassword = Str::random(8);
        $user->password = bcrypt($plainPassword);
        $user->must_change_password = true; // L'utente deve cambiare la password al primo accesso
    
        // Se è bloccato, sbloccalo e azzera il RateLimiter
        if ($user->is_blocked == 1) {
            $user->is_blocked = 0;
    
            $throttleKey = Str::lower($user->email);
            RateLimiter::clear($throttleKey);
    
            Log::info("RateLimiter azzerato e utente sbloccato per: " . $user->email);
        }
    
        $user->save();
    
        try {
            //Vecchio metodo invia la mail direttamente tramite microsoft
            // $mailer = new SendNewPassword($user, $plainPassword,);
            // $mailer->sendResetPassword(); // Invia email con password temporanea
            $mailer = new SendNewPassword($user, $plainPassword, 'reset');
            $mailer->send(); // Invia email con password temporanea in maniera dinamica a seconda di quello che è specificato nel file .env
        } catch (\Throwable $e) {
            // Log::error('Errore invio password con Microsoft Graph: ' . $e->getMessage());
            Log::error('Errore invio password dinamico: ' . $e->getMessage());
        }
    
        return response()->json(['message' => 'Password resettata. L\'utente è stato anche sbloccato se necessario.']);
    }

}