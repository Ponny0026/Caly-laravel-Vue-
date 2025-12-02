<?php

/**
 * Traduzioni usate nelle pagine Blade.
 *
 *    Come usarle nei Blade:
 *    @lang('translations.login.email')
 *    oppure
 *    {{ __('translations.login.email') }}
 *
 * Nelle pagine Vue: vedere resources/js/locales
 */

return [
  'login' => [
      'title' => 'Login',
      'email' => 'Email',
      'password' => 'Password',
      'forgot' => 'Password dimenticata?',
      'submit' => 'Login',
      'language' => 'Lingua',
  ],
  'blockAttemps' => [
    'nAttemps' => 'Credenziali non corrette. Tentativi rimasti:',
    'alert'    => "Tentativi superati. Contatta  un'amministratore.",
    'notification' => "Il tuo account è stato disabilitato. Contatta un'amministratore."
  ],
  'cal' => [
      'limit' => 'Sono attualmente connessi troppi utenti. [Limite CAL raggiunto]'
  ],
];
