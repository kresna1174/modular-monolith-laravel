<?php

namespace Core\Email\Engine\Interfaces;

interface EmailEngineInterface {

    public function send($to, string $subject, string $bodyContent, array $attachment = null);
}