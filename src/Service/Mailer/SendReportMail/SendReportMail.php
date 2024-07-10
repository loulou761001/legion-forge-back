<?php

declare(strict_types=1);

namespace App\Service\Mailer\SendReportMail;

use App\Service\Mailer\BaseMailer;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendReportMail extends BaseMailer
{
    /**
     * @throws TransportExceptionInterface
     */
    public function sendEmail(string $message, string $username, int $userId, string $url): void
    {
        $content = '<div>
          <h1 class="title">LegionForge report:</h1>
          <hr>
          <p>' . $username . ' (id:' . $userId . ') has sent a report concerning the following url :</p>
          <a target="_blank" href="' . $url . '">' . $url . '</a>
          <p>With the following message:</p>
          <p>' . $message . '</p>
      </div>';
        $text = 'LegionForge report: ' . $url;
        $subject = 'New LegionForge report';
        $this->sendEmailBase('adm.legionforge@gmail.com', $content, $text, $subject);
    }
}
