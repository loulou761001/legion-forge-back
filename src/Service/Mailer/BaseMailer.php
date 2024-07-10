<?php

declare(strict_types=1);

namespace App\Service\Mailer;

use App\Constants\LogoSvg\LogosSvg;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class BaseMailer
{
    private MailerInterface $mailer;
    private LogosSvg $logos;

    public function __construct(MailerInterface $mailer, LogosSvg $logos)
    {
        $this->mailer = $mailer;
        $this->logos = $logos;
    }

    public function sendEmailBase(string $email, string $content, string $text, string $subject): void
    {
        $recipient = $email;
        if ($_ENV['APP_ENV'] !== 'prod') {
            $recipient = $_ENV['MAIL_CATCHER'];
        }

        $email = (new Email())
            ->to($recipient)
            ->to($email)
            ->subject($subject)
            ->text($text)
            ->html('<style>
        * {
            text-align: center;
            color: #1A202C;
            font-family: -apple-system,BlinkMacSystemFont,"Segoe UI",Helvetica,Arial,sans-serif,"Apple Color Emoji","Segoe UI Emoji","Segoe UI Symbol";
        }
        body {
            padding: 1rem;
        }
        .title {
            text-align: start;
        }
    </style>' . $content . $this->logos->logoAnvilSvg);
        try {
            $this->mailer->send($email);
        } catch (TransportExceptionInterface $e) {
            throw $e;
        }
    }
}
