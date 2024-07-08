<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\GameSystem;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class GameFixtures extends Fixture implements DependentFixtureInterface
{
    public UserRepository $userRepository;
    public function __construct(UserRepository $userRepository)
    {
        $this->userRepository = $userRepository;
    }

    public function getDependencies(): array
    {
        return [
            UserFixtures::class,
            TagFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $games = [
            [
                'createdById' => 1,
                'name' => 'Game 1',
                'description' => 'A fierce army known for their relentless bravery and crimson armor.',
                'shortDescription' => 'Relentless and brave with crimson armor.',
            ],
            [
                'createdById' => 1,
                'name' => 'Warhammer',
                'description' => 'Stealthy and lethal, this army strikes from the shadows with unparalleled precision.',
            ],
            [
                'createdById' => 1,
                'name' => 'Jsp game',
                'description' => 'Elite warriors clad in golden armor, known for their honor and valor.',
                'shortDescription' => 'Elite warriors in golden armor.',
            ],
            [
                'createdById' => 1,
                'name' => 'Fantasy Game',
                'description' => 'Defenders of the icy north, they wield frost magic and heavy armor.',
                'shortDescription' => 'Wielders of frost magic.',
            ],
        ];
        foreach ($games as $index => $game) {
//      $createdBy = $this->userRepository->find($army['createdById']);
            $createdBy = $this->getReference('user_' . $game['createdById']);
            $newArmy = new GameSystem();
            $newArmy->setCreatedBy($createdBy);
            $newArmy->setName($game['name']);
            $newArmy->setDescription($game['description']);
            $newArmy->setShortDescription($game['shortDescription'] ?? null);
            $manager->persist($newArmy);
            $this->addReference('game_' . $index + 1, $newArmy);
        }

        $manager->flush();
    }
}
