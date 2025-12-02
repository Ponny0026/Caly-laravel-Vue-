<?php
namespace App\Mail;

use App\Helpers\MailRouting;
use GuzzleHttp\Client;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use App\Mail\NewPasswordMail;

class SendNewPassword
{
    use MailRouting;

    protected $user;
    protected $password;
    protected $mode;
    
    
     public function send()
    {
        return $this->sendMailDynamically(
            fn() => $this->sendViaSMTP(),
            fn() => $this->sendViaGraph()
        );
    }


    // Metodo di invio via SMTP
    public function sendViaSMTP()
    {
        Log::info('SMTP: Inizio invio a ' . $this->user->email);

        try {
            Mail::to($this->user->email)->send(
                new NewPasswordMail($this->user, $this->password, $this->mode)
            );
            Log::info('SMTP: Mail inviata correttamente');
        } catch (\Throwable $e) {
            Log::error('SMTP: Errore durante invio mail: ' . $e->getMessage());
        }
    }


    public function __construct(User $user, string $password, string $mode = 'reset') 
    {
        $this->user = $user;
        $this->password = $password;
        $this->mode = $mode;
    }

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

    // Funzione per inviare l'email tramite Microsoft Graph quando si crea un nuovo utente
    public function sendViaGraph()
    {
        $accessToken = $this->getAccessToken();

        $subject = $this->mode === 'creation'
            ? 'Le tue credenziali di accesso'
            : 'La tua password è stata resettata';

        $body = $this->mode === 'creation'
            ? "Ciao {$this->user->name},<br><br>
            Benvenuto! Le tue credenziali per accedere sono le seguenti:<br>
            <p>Password temporanea:</p> 
            <p style='font-size: 24px; font-weight: bold; color: #2c3e50;'>
                {$this->password}
            </p>
            <br>
            <a href=''>Clicca qui per accedere</a><br><br>
            Ti verrà chiesto di cambiarla al primo accesso."
            : "Ciao {$this->user->name},<br><br>
            La tua password è stata resettata.<br>
            <p>Nuova password temporanea:</p> 
            <p style='font-size: 24px; font-weight: bold; color: #2c3e50;'>
                {$this->password}
            </p>
            <br>
            <a href=''>Clicca qui per accedere</a><br><br>
            Ti verrà chiesto di cambiarla al primo accesso.";

        $mailData = [
            'message' => [
                'subject' => $subject,
                'body' => [
                    'contentType' => 'HTML',
                    'content' => $body,
                ],
                'toRecipients' => [
                    [
                        'emailAddress' => [
                            'address' => $this->user->email,
                        ],
                    ],
                ],
            ]
        ];

        $client = new Client();
        $response = $client->post('', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => $mailData,
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }


    // Funzione per inviare l'email tramite Microsoft Graph quando si resetta la password
    // public function sendResetPassword()
    // {
    //     $accessToken = $this->getAccessToken();

    //     $mailData = [
    //         'message' => [
    //             'subject' => 'La tua password è stata resettata',
    //             'body' => [
    //                 'contentType' => 'Text',
    //                 'content' => "Ciao {$this->user->name},\n
    //                                 La tua password è stata resettata.\n
    //                                 La nuova password temporanea èXXX: {$this->password}\n
    //                                 Accedi a questo link: \n
    //                                 Ti ricordiamo che questa password è provvisoria, e al primo accesso ti verrà chiesto di inserire una nuova password.",
    //             ],
    //             'toRecipients' => [
    //                 [
    //                     'emailAddress' => [
    //                         'address' => $this->user->email,
    //                     ],
    //                 ],
    //             ],
    //         ]
    //     ];

    //     $client = new Client();
    //     $response = $client->post('', [
    //         'headers' => [
    //             'Authorization' => 'Bearer ' . $accessToken,
    //             'Content-Type' => 'application/json',
    //         ],
    //         'json' => $mailData,
    //     ]);

    //     return json_decode($response->getBody()->getContents(), true);
    // }
}
