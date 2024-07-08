<?php

declare(strict_types=1);

namespace App\Service\Mailer\SendPasswordToken;

use App\Service\Mailer\BaseMailer;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendPasswordToken extends BaseMailer
{
    /**
     * @throws TransportExceptionInterface
     */
    public function sendEmail(string $email, string $username, string $token, bool $reset = false): void
    {
        $content = $reset ?
          '<div>
          <h1 class="title">Hello '.$username.'!</h1>
          <hr>
          <p>Here is your code used to reset your password :</p>
          <h2>' . $token . '</h2>
      </div>'
          :
          '<div>
          <h1 class="title">Hello '.$username.', welcome to Legion Forge!</h1>
          <hr>
          <p>Here is your code used to set your password :</p>
          <h2>' . $token . '</h2>
      </div>';
        $text = 'Welcome to Legion Forge! Here is your code used to set your password : ' . $token;
        $subject = $reset ? 'Welcome to Legion Forge!' : 'Reset your Legion Forge password';
        $this->sendEmailBase($email, $content, $text, $subject);
    }
}
