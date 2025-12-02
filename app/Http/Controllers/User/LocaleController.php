<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;

class LocaleController extends Controller
{
    public function updateLocale(Request $request)
    {
        // Valida che il campo `locale` sia presente, di tipo stringa e tra i valori ammessi.
        $request->validate([
            'locale' => 'required|string|in:en,it',
        ]);

        // Recupera l'utente autenticato e aggiorna il campo `locale` nel profilo.
        $user = $request->user();
        $user->locale = $request->input('locale');
        $user->save();

        // Crea un cookie `locale` con la lingua selezionata, valido per 30 giorni.
        Cookie::queue('locale', $request->input('locale'), 60 * 24 * 30);

        // Restituisce una risposta JSON di successo.
        return response()->json(['message' => 'Locale updated successfully']);
    }
}
