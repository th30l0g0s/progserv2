<?php

namespace Mails;

interface MailerInterface {
    public function send(string $toEmail, string $toName, string $subject, string $body): void;
}
