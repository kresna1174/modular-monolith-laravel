<?php

namespace Core\Email\Traits;

use App\Services\Interfaces\EmailManagerServiceInterface;
use Core\Email\EmailTemplate;

trait EmailServiceTrait {

    private function sendEmail($email, $subject, $template, $emailData)
    {
        $emailManagerService = app()->make(EmailManagerServiceInterface::class);

        $content = EmailTemplate::template($template, $emailData);
        $emailManagerService->send($email, $subject, $content);
    }

}

?>