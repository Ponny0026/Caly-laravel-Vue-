<?php

use Laravel\Fortify\Fortify;
use Laravel\Fortify\RoutePath;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Cookie;
use App\Http\Controllers\MicrosoftController;
use App\Http\Controllers\User\UserController;
use App\Http\Controllers\User\LocaleController;
use App\Http\Controllers\User\TwoFactorController;
use App\Http\Middleware\EnsureTwoFactorIsVerified;
use App\Http\Controllers\User\SessionPingController;
use Laravel\Fortify\Http\Controllers\NewPasswordController;
use Laravel\Fortify\Http\Controllers\PasswordResetLinkController;
use App\Http\Controllers\Api\UtenteController; // serve per fare la chiamata API per gli utenti che fanno il cambio della password
use App\Http\Middleware\CheckModulePermission;
use App\Models\ModulePermission;

Route::get(
    RoutePath::for('password.request', '/forgot-password'),
    function () {
        return view('auth.passwords.email');
    }
)
    ->name('password.request');

//Route::get('password/reset', [PasswordResetLinkController::class, 'create'])->name('password.request');
//Route::post('password/email', [PasswordResetLinkController::class, 'store'])->name('password.email');
//Route::get('password/reset/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
//Route::post('password/reset', [NewPasswordController::class, 'store'])->name('password.update');

// Raccoglie tutte le rotte dei moduli e dei suoi sottomoduli
foreach (glob(__DIR__ . '/modules/*.php') as $routeFile) {
    require $routeFile;
}

foreach (glob(__DIR__ . '/modules/**/*.php') as $routeFile) {
    require $routeFile;
}

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::get('/login', function () {
    session()->forget('2fa:user:id');
    return view('auth.login');
})->name('login');

Route::get('/set-locale/{locale}', function ($locale) {
    Cookie::queue('locale', $locale, 60 * 24 * 30); // 30 giorni
    return redirect()->back(); // o redirect('/login');
})->name('set.locale');


//Rotte protette da autenticazione
Route::middleware(['auth', EnsureTwoFactorIsVerified::class])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard.dashboard');
    })->name('dashboard');

    Route::get('/user/myprofile', function () {
        return view('users.myprofile');
    });

    Route::patch('/user/change-locale', [LocaleController::class, 'updateLocale']);

    /*
    Route::get('/user/userManagement', function () {
        return view('userManagement/userManagement');
    })->middleware('adminOrSuperadmin')->name('user.management');
    */
    Route::get('/user/userManagement', function () {
        return view('userManagement/userManagement');
    })->name('user.management');

    Route::post('/caly/ping', [SessionPingController::class, 'update'])->name('caly.ping'); // Ping da Vue per tenere viva la sessione ed evitare CAL bloccate.


    // Moduli e funzioni visibili all'utente
    Route::get('/user/modules-permissions', function () {
        $userId = Auth::id();
        $permissions = ModulePermission::forUser($userId)->get();

        return [
            'modules' => $permissions->pluck('module_code')->unique()->values(),
            'functions' => $permissions->pluck('function_code')->unique()->values(),
        ];
    });


});

Route::get('/two-factor-email', function () {
    return view('auth.two-factor-email');
})->name('two-factor.email');

Route::post('/two-factor-email', [TwoFactorController::class, 'verifyEmailOtp']);


// -------------------------------------- TEST ---------------------------------------------------
Route::post('/password/change', [UtenteController::class, 'updatePassword'])
    ->middleware('auth')
    ->name('password.change.submit');

Route::get('/change-password', function () {
    return view('changePassword');
})->name('changePassword.page');


Route::get('/redirect-after-login', function () {
    if (session()->has('2fa:user:id')) {
        return redirect()->route('two-factor.email');
    }

    if (session()->has('login.id')) {
        return view('auth.two-factor-app');
    }

    // ✅ Controllo cambio password obbligatorio
    $user = Auth::user();
    if ($user && $user->must_change_password) {
        return redirect()->route('changePassword.page');
    }

    return redirect()->route('dashboard');
});


// -------------------------------------- FINE TEST ---------------------------------------------------


//ORIGINALE FUNZIONANTE SENZ IL CONTROLLO DEL PRIMO ACCESSO
// Route::get('/redirect-after-login', function () {
//     if (session()->has('2fa:user:id')) {
//         return redirect()->route('two-factor.email');
//     } else if (session()->has('login.id')) {
//         return view('auth.two-factor-app');
//     }

//     return redirect()->route('dashboard');
// });



Route::get('/two-factor-app', function () {
    return view('auth.two-factor-app');
});

/*
Route::post('/user/enable-two-factor-authentication', [TwoFactorController::class, 'enableAppAuthenticator'])
    ->middleware(['auth', 'verified'])
    ->name('two-factor.enable');
*/
Route::post('/user/enable-otp-authentication', [TwoFactorController::class, 'enableEmailOtp'])
    ->middleware(['auth', 'verified'])
    ->name('otp-two-factor-custom.enable');


Route::post('/user/update-profile', [UserController::class, 'update'])
    ->middleware(['auth', 'verified'])
    ->name('otp-two-factor.enable');



Route::get('/bloccato', function () {
    return view('auth.bloccato');
})->name('bloccato');


Route::post('/send-email', [MicrosoftController::class, 'sendMail']);
