<?php

namespace App\Helpers;

trait MailRouting
{
    public function sendMailDynamically(callable $sendViaSMTP, callable $sendViaGraph)
    {
        switch (env('MAIL_PROVIDER')) {
            case 'microsoft':
                return $sendViaGraph();
            case 'smtp':
            case 'mailtrap':
            default:
                return $sendViaSMTP();
        }
    }
}
