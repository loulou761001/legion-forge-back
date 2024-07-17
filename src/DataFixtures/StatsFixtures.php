<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Stat;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class StatsFixtures extends Fixture implements DependentFixtureInterface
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
      GameFixtures::class,
      ArmyFixtures::class,
    ];
  }

  public function load(ObjectManager $manager): void
  {
    $stats = [
      [
        'createdById' => 1,
        'gameId' => 'boltaction',
        'name' => 'Range',
        'shortName' => 'Rng',
        'type' => 'weapon',
      ],
      [
        'createdById' => 1,
        'gameId' => 'boltaction',
        'name' => 'Attack',
        'shortName' => 'Atk',
        'type' => 'weapon',
      ],

      [
        'createdById' => 1,
        'gameId' => 'warhammer40000',
        'name' => 'Range',
        'shortName' => 'Rng',
        'type' => 'weapon',
      ],
      [
        'createdById' => 1,
        'gameId' => 'warhammer40000',
        'name' => 'Attack',
        'shortName' => 'Atk',
        'type' => 'weapon',
      ],

      [
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Magic Cost',
        'shortName' => 'MC',
        'type' => 'weapon',
      ],
      [
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Magic Damage',
        'shortName' => 'MgD',
        'type' => 'weapon',
      ],
      [
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Range',
        'shortName' => 'Rng',
        'type' => 'weapon',
      ],
      [
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Physical Damage',
        'shortName' => 'PhD',
        'type' => 'weapon',
      ],
    ];
    foreach ($stats as $stat) {
      $createdBy = $this->getReference('user_' . $stat['createdById']);
      $game = $this->getReference($stat['gameId']);
      $newStat = new Stat();
      $newStat->setCreatedBy($createdBy);
      $newStat->setName($stat['name']);
      $newStat->setShortName($stat['shortName']);
      $newStat->setType($stat['type']);
      $newStat->setGame($game);
      $manager->persist($newStat);
      $this->addReference('stat_' . $stat['gameId'] . '_' . strtolower(str_replace([' ', '.', '/', '-', '(', ')'], '', $newStat->getName())), $newStat);
    }

    $manager->flush();
  }
}
