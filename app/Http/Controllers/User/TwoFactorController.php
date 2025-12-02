<?php

namespace App\Http\Controllers\User;

use App\Models\User;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\TwoFactorAuthenticationProvider;

class TwoFactorController extends Controller
{
    protected $provider;

    public function __construct(TwoFactorAuthenticationProvider $provider)
    {
        $this->provider = $provider;
    }

    public function enableAppAuthenticator(Request $request)
    {
        $user = User::find($request->user()->id);
        

        $user->forceFill([
            'two_factor_secret' => encrypt($this->provider->generateSecretKey()),
            'enabled_two_factor' => 2,
            'two_factor_recovery_codes' => encrypt(json_encode(
                collect(range(1, 8))->map(fn () => Str::random(10))->all()
            )),
        ])->save();


        return response()->json(['message' => '2FA attivata e custom field settato ✅']);
    }

    public function enableEmailOtp(Request $request)
    {
        $user = User::find($request->user()->id);
        

        $user->forceFill([
            'two_factor_secret' => "",
            'enabled_two_factor' => 1,
            'two_factor_recovery_codes' => "",
        ])->save();


        return response()->json(['message' => '2FA attivata e custom field settato ✅']);
    }

    public function verifyEmailOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:5',
        ]);

        $userId = session('2fa:user:id');
        $user = User::find($userId);

        if (!$user || $user->two_factor_email_otp !== $request->otp || now()->greaterThan($user->two_factor_email_otp_expires_at)) {
            return back()->withErrors(['otp' => 'OTP non valido o scaduto']);
        }

        // OTP valido
        $user->two_factor_email_otp = null;
        $user->two_factor_email_otp_expires_at = null;
        $user->save();

        Auth::login($user);

        session()->forget('2fa:user:id');

        return redirect()->intended(config('fortify.home'));
    }
}
