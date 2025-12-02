<?php
namespace App\Actions\Fortify;

use App\Helpers\MailRouting;
use GuzzleHttp\Client;
use Illuminate\Mail\Mailable;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;


class TwoFactorMailOTP extends Mailable
{
    use Queueable, SerializesModels, MailRouting;

    public $otp;
    public $user;

    public function __construct($user, $otp)
    {
        $this->otp = $otp;
        $this->user = $user;
    }


    public function dispatch()
    {
        return $this->sendMailDynamically(
            fn() => $this->sendViaSMTP(),
            fn() => $this->sendViaGraph()
        );
    }



    public function sendViaSMTP()
    {
        Log::info('SMTP OTP: Inizio invio a ' . $this->user->email);

        try {
            Mail::to($this->user->email)->send($this);
            Log::info('SMTP OTP: Mail inviata correttamente');
        } catch (\Throwable $e) {
            Log::error('SMTP OTP: Errore durante invio mail: ' . $e->getMessage());
        }
    }


    public function build()
    {
        return $this->subject('Il tuo codice OTP')
                    ->view('auth.emailotp')
                    ->with([
                        'otp' => $this->otp,
                        'user' => $this->user,
                    ]);
    }


    // Metodo per inviare la mail tramite Microsoft Graph
    public function sendViaGraph()
    {
        // Ottieni il token di accesso per l'API di Microsoft Graph
        $accessToken = $this->getAccessToken();

        // Crea il corpo della mail
        $mailData = [
            'message' => [
                'subject' => 'Il tuo codice OTP',
                'body' => [
                    'contentType' => 'HTML',
                    'content' => "
                        <div style='font-family: Arial, sans-serif; font-size: 16px; color: #333;'>
                            <p>Ciao <strong>{$this->user->name}</strong>,</p>

                            <p>Il tuo codice OTP per completare l'accesso è:</p>

                            <p style='font-size: 24px; font-weight: bold; color: #2c3e50;'>
                                {$this->otp}
                            </p>

                            <p>Questo codice è valido per 5 minuti.</p>

                            <p style='color: #888; font-size: 12px;'>callps 300 - Accesso sicuro</p>
                        </div>
                    ",
                ],
                'toRecipients' => [
                    [
                        'emailAddress' => [
                            'address' => $this->user->email,
                        ],
                    ],
                ],
            ],
        ];

        // Usa Guzzle per inviare la richiesta HTTP
        $client = new Client();
        $response = $client->post('', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => $mailData,
        ]);

        // Puoi anche gestire la risposta per controllare il successo o errore
        return json_decode($response->getBody()->getContents(), true);
    }

    // Ottieni il token di accesso per autenticarsi con Microsoft Graph
    private function getAccessToken()
    {
        $client = new Client();
        $response = $client->post('https://login.microsoftonline.com/' . env('MICROSOFT_TENANT_ID') . '/oauth2/v2.0/token', [
            'form_params' => [
                'client_id' => env('MICROSOFT_CLIENT_ID'),
                'client_secret' => env('MICROSOFT_CLIENT_SECRET'),
                'scope' => 'https://graph.microsoft.com/.default',
                'grant_type' => 'client_credentials',
            ],
        ]);

        $body = json_decode($response->getBody(), true);
        return $body['access_token'];
    }
}

