<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use GuzzleHttp\Client;

class MicrosoftController extends Controller
{
    public function getAccessToken()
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

    public function sendMail(Request $request)
    {
        $accessToken = $this->getAccessToken();  // Ottieni il token di accesso

        $client = new Client();
        $response = $client->post('', [
            'headers' => [
                'Authorization' => 'Bearer ' . $accessToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'message' => [
                    'subject' => $request->subject,
                    'body' => [
                        'contentType' => 'Text',
                        'content' => $request->body,
                    ],
                    'toRecipients' => [
                        [
                            'emailAddress' => [
                                'address' => $request->to,
                            ],
                        ],
                    ],
                ],
            ],
        ]);

        return response()->json(['status' => 'Email sent']);
    }       

}
