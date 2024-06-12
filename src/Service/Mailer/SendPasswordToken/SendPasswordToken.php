<?php

namespace App\Service\Mailer\SendPasswordToken;

use App\Service\Mailer\BaseMailer;
use Symfony\Component\Mailer\Exception\TransportExceptionInterface;

class SendPasswordToken extends BaseMailer
{
  /**
   * @throws TransportExceptionInterface
   */
  public function sendEmail(string $email,string $username, string $token): void
  {
    $content = '<div>
                    <h1 class="title">Hello '.$username.', welcome to Legion Forge!</h1>
                    <hr>
                    <p>Here is your code used to set your password :</p>
                    <h2>' . $token . '</h2>
                </div>';
    $text = 'Welcome to Legion Forge! Here is your code used to set your password : ' . $token;
    $subject = 'Welcome to Legion Forge!';

    $this->sendEmailBase($email, $content, $text, $subject);
  }
}