<?php

declare(strict_types=1);

namespace App\Service\Auth;

use App\Entity\User;
use App\Repository\UserRepository;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class PasswordSetter
{
    private UserPasswordHasherInterface $hasher;
    private UserRepository $userRepository;
    public function __construct(UserPasswordHasherInterface $hasher, UserRepository $userRepository)
    {
        $this->hasher = $hasher;
        $this->userRepository = $userRepository;
    }

    public function passwordSetter(array $formData, User $currentUser): void
    {
        $plainPassword = $formData['plainPassword'];
        $hashedPassword = $this->hasher->hashPassword($currentUser, $plainPassword);
        $currentUser->setPassword($hashedPassword);
        $currentUser->addRole('ROLE_ACTIVE');
        $currentUser->setToken(null);
        $currentUser->setTokenTime(null);
        $this->userRepository->save($currentUser, true);
    }
}
