<?php

namespace app\services;

use Yii;

class EmailService
{
    public function send(string $to, string $subject, string $body): bool
    {
        return Yii::$app->mailer
            ->compose()
            ->setFrom('mnnoroozmahani@yahoo.com')
            ->setTo($to)
            ->setSubject($subject)
            ->setTextBody($body)
            ->send();
    }
}