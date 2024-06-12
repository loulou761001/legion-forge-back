<?php

namespace App\Service\Mailer;

use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class BaseMailer
{
  public $mailer;

  public function __construct(MailerInterface $mailer)
  {
    $this->mailer = $mailer;
  }

  public function sendEmailBase(string $email, string $content, string $text, string $subject)
  {
    $email = (new Email())
      ->to($_ENV['APP_ENV'] === "prod" ? $email : $_ENV['MAIL_CATCHER'])
      ->subject($subject)
      ->text($text)
      ->html('<style>
        * {
            color: #1A202C;
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol";
        }
    </style>' . $content);

    try {
      $this->mailer->send($email);
    } catch (TransportExceptionInterface $e) {
      dump($e);
      throw $e;
    }
  }
}