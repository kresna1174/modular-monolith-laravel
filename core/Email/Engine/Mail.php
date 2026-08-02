<?php

namespace Core\Email\Engine;

use Core\Email\Engine\Interfaces\EmailEngineInterface;
use Core\Email\Mail\BaseMail;
use Illuminate\Support\Facades\Mail as FacadesMail;

class Mail implements EmailEngineInterface {    
    
    public function send($to, $subject, $bodyContent, $attachment = null)
    {
        $mail = FacadesMail::to($to['to']);
        if (!empty($to['cc'])) {
            $mail->cc($to['cc']);                    
        }

        if (!empty($to['bcc'])) {
            $mail->bcc($to['bcc']);
        }

        $mail->send(new BaseMail($subject, $bodyContent, $attachment));        
    }
}