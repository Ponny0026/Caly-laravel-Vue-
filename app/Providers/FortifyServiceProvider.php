<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Laravel\Fortify\Fortify;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Actions\Fortify\CreateNewUser;
use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use App\Actions\Fortify\TwoFactorMailOTP;
use App\Actions\Fortify\ResetUserPassword;
use App\Actions\Fortify\UpdateUserPassword;
use Illuminate\Support\Facades\RateLimiter;
use Laravel\Fortify\Contracts\LogoutResponse;
use Laravel\Fortify\Actions\AttemptToAuthenticate;
use App\Actions\Fortify\UpdateUserProfileInformation;
use App\Actions\Fortify\LogoutResponse as CustomLogoutResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Fortify\Contracts\RequestPasswordResetLinkViewResponse;

class FortifyServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LogoutResponse::class, CustomLogoutResponse::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Fortify::createUsersUsing(CreateNewUser::class);
        Fortify::updateUserProfileInformationUsing(UpdateUserProfileInformation::class);
        Fortify::updateUserPasswordsUsing(UpdateUserPassword::class);
        Fortify::resetUserPasswordsUsing(ResetUserPassword::class);
        Fortify::requestPasswordResetLinkView(RequestPasswordResetLinkViewResponse::class);

        RateLimiter::for('login', function (Request $request) {
            $throttleKey = Str::transliterate(Str::lower($request->input(Fortify::username())) . '|' . $request->ip());

            return Limit::perMinute(5)->by($throttleKey);
        });

        RateLimiter::for('two-factor', function (Request $request) {
            return Limit::perMinute(5)->by($request->session()->get('login.id'));
        });

        Fortify::loginView(function () {
            return view('auth.login');
        });

        Fortify::twoFactorChallengeView(function () {
            return view('auth.two-factor-app'); // <-- il tuo blade personalizzato
        });


        Fortify::authenticateUsing(function (Request $request) {

            $key = Str::lower($request->input(Fortify::username())); // chiave solo basata su email
            $maxAttempts = 2;

            // Troppi tentativi → disabilita utente e blocca
            if (RateLimiter::tooManyAttempts($key, $maxAttempts)) {
                $user = User::where('email', $request->input('email'))->first();

                if ($user && $user->is_blocked != 1) {
                    $user->is_blocked = 1;
                    $user->save();
                }

                throw \Illuminate\Validation\ValidationException::withMessages([
                    Fortify::username() => [__('translations.blockAttemps.alert')],
                ])->status(422);
            }

            // Trova utente
            $user = User::where('email', $request->input('email'))->first();

            // CAL
            // Se l'utente esiste e non è Superadmin, esegui il controllo sul limite delle CAL attive
            if ($user && $user->type !== 1) {

                // Recupera il numero massimo di CAL consentite dall'istanza
                $maxCAL = (int) DB::table('instance_settings')
                    ->where('key', 'max_cal')
                    ->value('value') ?? 1;

                // Considera attive solo le sessioni con last_activity negli ultimi 60 secondi (last_activity rinfrescata tramite ping nel file "topbar.vue")
                $timeout = now()->subSeconds(60)->timestamp;

                // Conta quante sessioni attive ci sono attualmente:
                // - solo utenti con user_id valorizzato
                // - solo utenti di tipo diverso da superadmin (type != 1)
                // - solo sessioni recenti (entro timeout)
                $activeSessions = DB::table('sessions')
                    ->join('users', 'sessions.user_id', '=', 'users.id')
                    ->where('sessions.last_activity', '>=', $timeout)
                    ->where('users.type', '!=', 1)
                    ->distinct('sessions.user_id')
                    ->count();

                // Log::info('[CAL CONTROLLO]', [
                //     'email' => $user->email,
                //     'timestamp' => now()->toDateTimeString(),
                //     'active_sessions' => $activeSessions,
                //     'max_cal' => $maxCAL
                // ]);

                if ($activeSessions >= $maxCAL) {
                    // Log::warning('[CAL BLOCKED LOGIN]', [
                    //     'email' => $user->email,
                    //     'timestamp' => now()->toDateTimeString(),
                    //     'active_sessions' => $activeSessions,
                    //     'max_cal' => $maxCAL
                    // ]);

                    throw \Illuminate\Validation\ValidationException::withMessages([
                        Fortify::username() => [__('translations.cal.limit')],
                    ])->status(422);
                }
            } else {
                // Log::info('[CAL CONTROLLO - SUPERADMIN]', [
                //     'email' => $user->email,
                //     'timestamp' => now()->toDateTimeString(),
                // ]);
            }


            // Se disabilitato → blocca
            if ($user && $user->is_blocked == 1) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    Fortify::username() => [__('translations.blockAttemps.notification')],
                ])->status(422);
            }

            // Login corretto
            if (
                $user &&
                Hash::check($request->password, $user->password) &&
                $user->active
            ) {
                RateLimiter::clear($key); // reset tentativi

                // 2FA via OTP Email
                if ($user->enabled_two_factor == 1) {
                    if (session()->has('2fa:user:id')) {
                        return $user;
                    }

                    $otp = rand(10000, 99999);
                    $user->two_factor_email_otp = $otp;
                    $user->two_factor_email_otp_expires_at = now()->addMinutes(5);
                    $user->save();

                    //Mail::to($user->email)->send(new \App\Actions\Fortify\TwoFactorMailOTP($otp));
                    $mail = new TwoFactorMailOTP($user, $otp);
                    // $mail->sendViaGraph();  // Invio dell'email tramite Microsoft Graph
                    $mail->dispatch();

                    session(['2fa:user:id' => $user->id]);

                    return $user;
                }

                // 2FA via App (TOTP)
                if ($user->enabled_two_factor == 2 && $user->two_factor_secret) {
                    session(['login.id' => $user->id]);
                    redirect('/two-factor-app')->send();
                    return null;
                }

                return $user;
            }

            // Login fallito → aggiungi penalità di 10 anni
            RateLimiter::hit($key, 60 * 60 * 24 * 365 * 10);
            $attempts = RateLimiter::remaining($key, $maxAttempts);

            throw \Illuminate\Validation\ValidationException::withMessages([
                // Fortify::username() => ["Credenziali non corrette. Tentativi rimasti: $attempts"],
                Fortify::username() => [__('translations.blockAttemps.nAttemps') . ' ' . $attempts + 1],
            ])->status(422);
        });
    }
}
