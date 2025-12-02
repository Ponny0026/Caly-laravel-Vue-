<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\Api\UtenteController;

// Route::get('/debug-route', fn () => ['status' => 'funziona']);
Route::get   ('/get-users', [UtenteController::class, 'getUsers']); // Rotta per prendere gli utenti disabilitati
Route::put   ('/utenti/{id}/update-disabled', [UtenteController::class, 'updateDisabled']); // Rotta per aggiornare il dato nel database
Route::delete('/utenti/{id}', [UtenteController::class, 'deleteUser']); // Rotta per eliminare un utente
Route::patch ('/utenti/{id}/stato', [UtenteController::class, 'setUserStatus']); // Rotta per aggiornare lo stato dell'utente
Route::get   ('/utenti/{id}', [UtenteController::class, 'getSingleUser']); // Rotta per prendere il singolo utente aggiornato
Route::patch ('/utenti/{id}', [UtenteController::class, 'updateUserData']); // Rotta per aggiornare i dati dell'utente
Route::post  ('/utenti/createUser', [UtenteController::class, 'createUser']); // Rotta per creare un nuovo utente
Route::post  ('/utenti/resetPassword/{user}', [UtenteController::class, 'resetPassword']); // Rotta per resettare la password

//require __DIR__.'/api/ManagementControl/api.php';
