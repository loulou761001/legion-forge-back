<?php

declare(strict_types=1);

namespace App\Service\Auth;

use App\Entity\User;
use App\Service\Mailer\SendPasswordToken\SendPasswordToken;
use Doctrine\ORM\EntityManagerInterface;

class GenerateSendToken
{
    private EntityManagerInterface $manager;
    private SendPasswordToken $sendPasswordToken;

    public function __construct(EntityManagerInterface $manager, SendPasswordToken $sendPasswordToken)
    {
        $this->manager = $manager;
        $this->sendPasswordToken = $sendPasswordToken;
    }

    public function generateSend(User $user, bool $isActive = false): void
    {
        $user->generateToken('0123456789', 6, false);
        $this->manager->persist($user);
        $this->manager->flush();
        $this->sendPasswordToken->sendEmail($user->getEmail(), $user->getUsername(), $user->getToken(), $isActive);
    }
}
