<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Weapon;
use App\Entity\WeaponStat;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class WeaponsFixtures extends Fixture implements DependentFixtureInterface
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
            StatsFixtures::class,
            RulesFixtures::class,
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $weapons = [
            [
                'gameId' => 'boltaction',
                'name' => 'Lee-Enfield Rifle',
                'description' => 'Standard-issue bolt-action rifle used by British infantry, reliable and effective at medium Range.',
                'stats' => [
                    'Range' => 24,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['rapidfire', 'assault'],
                'name' => 'Thompson Submachine Gun',
                'description' => 'American submachine gun known for its rate of fire and compact design, used in close quarters combat.',
                'stats' => [
                    'Range' => 12,
                    'Attack' => 2, // Two shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['rapidfire', 'assault'],
                'name' => 'MP-40 Submachine Gun',
                'description' => 'German submachine gun known for its accuracy and compact design, used in close quarters combat.',
                'stats' => [
                    'Range' => 12,
                    'Attack' => 2, // Two shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['rapidfire', 'assault'],
                'name' => 'PPSh-41 Submachine Gun',
                'description' => 'Soviet submachine gun with a high-capacity drum magazine, favored for its rapid-fire capability.',
                'stats' => [
                    'Range' => 12,
                    'Attack' => 3, // Three shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'MG 42 Machine Gun',
                'description' => 'German machine gun renowned for its high rate of fire, often mounted on tripod for stability.',
                'stats' => [
                    'Range' => 36,
                    'Attack' => 4, // Four shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Type 99 LMG',
                'description' => 'Japanese light machine gun with a distinctive top-mounted magazine, providing sustained fire support.',
                'stats' => [
                    'Range' => 30,
                    'Attack' => 3, // Three shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'PIAT (Projector, Infantry, Anti Tank)',
                'rules' => ['armourpiercingap'],
                'description' => 'British anti-tank weapon, fired by infantry to immobilize and destroy armored vehicles.',
                'stats' => [
                    'Range' => 12,
                    'Attack' => 1,
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Panzerfaust',
                'rules' => ['armourpiercingap'],
                'description' => 'German disposable anti-tank weapon, used by infantry to engage armored targets at close Range.',
                'stats' => [
                    'Range' => 6,
                    'Attack' => 1,
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Bazooka M1',
                'rules' => ['armourpiercingap'],
                'description' => 'American shoulder-fired anti-tank rocket launcher, effective against armored vehicles.',
                'stats' => [
                    'Range' => 12,
                    'Attack' => 1,
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Karabiner 98k',
                'description' => 'Standard-issue bolt-action rifle of the German Wehrmacht, known for its accuracy and reliability.',
                'stats' => [
                    'Range' => 30,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['sniper'],
                'name' => 'Scoped Karabiner 98k',
                'description' => 'Standard-issue bolt-action rifle of the German Wehrmacht, known for its accuracy and reliability.',
                'stats' => [
                    'Range' => 36,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Mosin-Nagant M91/30',
                'description' => 'Soviet bolt-action rifle widely used by infantry and snipers, effective at long Ranges.',
                'stats' => [
                    'Range' => 30,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['sniper'],
                'name' => 'Scoped Mosin-Nagant M91/30',
                'description' => 'Soviet bolt-action rifle widely used by infantry and snipers, effective at long Ranges.',
                'stats' => [
                    'Range' => 36,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Type 38 Arisaka',
                'description' => 'Japanese bolt-action rifle, sturdy and durable, favored for its reliability in harsh conditions.',
                'stats' => [
                    'Range' => 30,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['sniper'],
                'name' => 'Scoped Type 38 Arisaka',
                'description' => 'Japanese bolt-action rifle, sturdy and durable, favored for its reliability in harsh conditions.',
                'stats' => [
                    'Range' => 36,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'M1 Garand',
                'description' => 'American semi-automatic rifle, known for its distinctive "ping" sound when the clip is ejected after the last shot.',
                'stats' => [
                    'Range' => 30,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'rules' => ['sniper'],
                'name' => 'Scoped Springfield Rifle',
                'description' => 'American bolt-action rifle, mostly used by snipers.',
                'stats' => [
                    'Range' => 36,
                    'Attack' => 1, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'M1 Carbine',
                'description' => 'American semi-automatic carbine, lighter than its rifle counterpart, and often issued to paratroopers.',
                'stats' => [
                    'Range' => 26,
                    'Attack' => 2, // Single shot
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'Bren Light Machine Gun',
                'description' => 'British light machine gun, favored for its accuracy and ease of use, capable of sustained fire.',
                'stats' => [
                    'Range' => 30,
                    'Attack' => 3, // Three shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'FG 42',
                'description' => 'German automatic rifle with a selective-fire capability, designed for paratroopers for its compact size and firepower.',
                'stats' => [
                    'Range' => 36,
                    'Attack' => 2, // Two shots in a burst
                ],
            ],
            [
                'gameId' => 'boltaction',
                'name' => 'BAR',
                'description' => 'The Browning Automatic Rifle (BAR) is a family of American automatic rifles and machine guns used by the United States and numerous other countries during the 20th century.',
                'stats' => [
                    'Range' => 34,
                    'Attack' => 2, // Two shots in a burst
                ],
            ],
        ];

        foreach ($weapons as $weapon) {
            $createdBy = $this->getReference('user_' . 1);
            $game = $this->getReference($weapon['gameId']);
            $newWeapon = new Weapon();
            $newWeapon->setCreatedBy($createdBy);
            $newWeapon->setName($weapon['name']);
            $newWeapon->setDescription($weapon['description'] ?? null);
            $newWeapon->setGame($game);
            foreach ($weapon['stats'] as $stat => $value) {
                $ruleFound = $this->getReference('stat_' . $stat);
                $newWeaponStat = new WeaponStat();
                $newWeaponStat->setWeapon($newWeapon);
                $newWeaponStat->setStat($ruleFound);
                $newWeaponStat->setValue($value);
                $manager->persist($newWeaponStat);
                $newWeapon->addWeaponStat($newWeaponStat);
            }

            if (isset($weapon['rules'])) {
                foreach ($weapon['rules'] as $rule) {
                    $ruleFound = $this->getReference('rule_' . $rule);
                    $newWeapon->addRule($ruleFound);
                }
            }

            $manager->persist($newWeapon);
            $this->addReference(strtolower(str_replace([' ', '.', '/', '-'], '', $weapon['name'])), $newWeapon);
        }

        $manager->flush();
    }
}
