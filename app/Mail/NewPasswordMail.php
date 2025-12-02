<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class NewPasswordMail extends Mailable
{
    use Queueable, SerializesModels;

    private $user;
    private $password;
    private $mode;

    public function __construct($user, $password, $mode = 'reset')
    {
        $this->user = $user;
        $this->password = $password;
        $this->mode = $mode;
    }

    public function build()
    {

        $subject = $this->mode === 'reset'
            ? 'La tua password è stata resettata'
            : 'Le tue credenziali di accesso';

Log::info('with() chiamato manualmente', [
    'user->name' => $this->user->name ?? 'manca',
]);

        return $this->subject($subject)
            ->view('emails.new-password')
            ->with([
                'user' => $this->user,
                'password' => $this->password,
                'mode' => $this->mode,
            ]);
    }

}
