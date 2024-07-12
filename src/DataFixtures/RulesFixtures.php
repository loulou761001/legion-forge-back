<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\SpecialRule;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class RulesFixtures extends Fixture implements DependentFixtureInterface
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
        $rules = [
            [
                'name' => 'Tough Fighter',
                'description' => 'Units with Tough Fighter are skilled in close combat, granting them a +1 bonus to close combat rolls.',
                'type' => 'unit',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Fanatical',
                'description' => 'Fanatics are known for their zeal in battle. They have Fearless and must always pass a morale check before retreating.',
                'type' => 'unit',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Marksman',
                'description' => 'Marksmen excel at picking off high-value targets. They can target specific models in enemy units, ignoring cover bonuses.',
                'type' => 'unit',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Veteran',
                'description' => 'Veterans are seasoned soldiers, providing a +1 bonus to their morale and skill checks.',
                'type' => 'unit',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Armoured',
                'description' => 'Armoured units can only be damaged by weapons with AP.',
                'type' => 'unit',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Engineer',
                'description' => 'Engineers are skilled in repairing vehicles and fortifications, allowing them to restore damaged units to full effectiveness.',
                'type' => 'unit',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],

            [
                'name' => 'Rapid Fire',
                'description' => 'Weapons with Rapid Fire have a higher rate of fire, allowing them to make twice as many shots at half range.',
                'type' => 'weapon',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'High Explosive',
                'description' => 'High Explosive weapons inflict additional damage against soft targets, causing D3 hits instead of 1 when rolling to wound. Also inflict D2 hits on armoured targets.',
                'type' => 'weapon',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Armour-piercing (AP)',
                'description' => 'Anti-tank weapons are specialized for penetrating armor. They allow to damage armoured units.',
                'type' => 'weapon',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Assault',
                'description' => 'Assault weapons are effective in close quarters combat, granting a +1 bonus to hit in assault phases.',
                'type' => 'weapon',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
            [
                'name' => 'Sniper',
                'description' => 'Sniper weapons are precise and deadly at long range. They allow targeted shots at enemy unit leaders, bypassing cover bonuses.',
                'type' => 'weapon',
                'createdById' => 1,
                'gameId' => 'boltaction',
            ],
        ];
        foreach ($rules as $rule) {
            $createdBy = $this->getReference('user_' . $rule['createdById']);
            $game = $this->getReference($rule['gameId']);
            $newRule = new SpecialRule();
            $newRule->setCreatedBy($createdBy);
            $newRule->setName($rule['name']);
            $newRule->setDescription($rule['description']);
            $newRule->setType($rule['type']);
            $newRule->setGame($game);
            $manager->persist($newRule);
            $this->addReference('rule_' . strtolower(str_replace([' ', '.', '/', '-', '(', ')'], '', $rule['name'])), $newRule);
        }

        $manager->flush();
    }
}
