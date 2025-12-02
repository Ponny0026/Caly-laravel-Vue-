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
      'forgot' => 'Forgot password?',
      'submit' => 'Login',
      'language' => 'Language',
  ],
  'blockAttemps' => [
    'nAttemps' => "Incorrect credentials. Attempts remaining:",
    'alert'    => "Too many attempts. Please contact an administrator.",
    'notification' => "Your account has been disabled. Please contact an administrator."
  ],
  'cal' => [
      'limit' => 'Too many users are currently connected. [CAL limit reached]'
  ],
];

