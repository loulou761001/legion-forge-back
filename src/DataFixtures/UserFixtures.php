<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserFixtures extends Fixture
{
    private UserPasswordHasherInterface $hasher;

    public function __construct(UserPasswordHasherInterface $hasher)
    {
        $this->hasher = $hasher;
    }

    public function load(ObjectManager $manager): void
    {
        $users = [
            ['email' => 'louis.cherik@gmail.com', 'username' => 'loulou76100'],
            ['email' => 'teste@test.fr', 'username' => 'test.testee'],
            ['email' => 'test@test.fr', 'username' => 'test.teste'],
            ['email' => 'test2@test.fr', 'username' => 'tEsT2'],
            ['email' => 'test3@test3=.fr', 'username' => 'test33test'],
        ];
        foreach ($users as $index => $user) {
            $newUser = new User();
            $newUser->setEmail($user['email']);
            $newUser->setUsername($user['username']);
            if ($index === 0) {
                $newUser->setRoles(['ROLE_USER', 'ROLE_ACTIVE', 'ROLE_GAME_CREATOR', 'ROLE_ADMIN']);
            } else {
                $newUser->setRoles(['ROLE_USER', 'ROLE_ACTIVE']);
            }
            $newUser->setPassword($this->hasher->hashPassword($newUser, 'test'));
            $manager->persist($newUser);
            $this->addReference('user_' . $index + 1, $newUser);
        }

        $manager->flush();
    }
}
