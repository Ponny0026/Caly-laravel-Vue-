<?php


use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use App\Models\User;
use Laravel\Fortify\Fortify;

require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

// Email dell’utente da sbloccare (modificabile)
$email = 'mario@rossi.com';

$user = User::where('email', $email)->first();

if (!$user) {
    echo "❌ Utente con email $email non trovato.\n";
    exit(1);
}

if ($user->is_blocked == 1) {
    $user->is_blocked = 0;
    $user->save();
    echo "✅ Utente riabilitato nel DB.\n";
} else {
    echo "ℹ️ Utente era già abilitato.\n";
}

// Calcola il throttleKey (solo email, come nel FortifyServiceProvider)
$throttleKey = Str::lower($user->email);
RateLimiter::clear($throttleKey);

echo "🧹 RateLimiter azzerato per chiave: $throttleKey\n";
echo "🎯 Operazione completata.\n";
