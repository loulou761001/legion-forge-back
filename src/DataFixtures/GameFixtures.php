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
                'name' => 'Bolt Action',
                'description' => 'Description:
Bolt Action is a tabletop miniatures game set during World War II. Players command forces consisting of infantry, tanks, and artillery. The game allows players to recreate historical battles or create their own scenarios, with each player controlling an army from a specific nation, featuring unique units and tactics.

Rules:
Setup: Choose a scenario or create one. Set up the battlefield with terrain and objectives. Deploy forces according to scenario rules.
Turn Sequence: Players alternate drawing Order Dice from a bag. Each die corresponds to a unit and determines its activation for the turn. Perform actions such as move, shoot, assault, or rally. Resolve actions with dice rolls to determine outcomes.
Combat: Use unit statistics and dice rolls to resolve shooting and close combat. Apply damage and remove casualties as necessary. Morale: Units may need to take morale tests based on combat results and other factors. Failing a morale test can result in units becoming pinned or fleeing.
Victory: Achieve scenario objectives or eliminate enemy forces to win the game.',
                'shortDescription' => 'WW2 themed strategy game.',
                'tags' => ['easy', 'skirmish', 'historical', 'dicedriven'],
            ],
            [
                'createdById' => 2,
                'name' => 'Warhammer Fantasy Battles',
                'description' => 'Description:
Warhammer Fantasy Battles is a tabletop miniatures game set in a high-fantasy world. Players command armies of various factions, including humans, elves, orcs, and undead. The game involves strategic movement, combat, and magic, allowing players to recreate epic battles between powerful forces.

Rules:
Setup: Choose a scenario or create one. Set up the battlefield with terrain and objectives. Deploy forces according to scenario rules.
Turn Sequence: Players take turns performing phases in a specific order. Phases include Movement, Magic, Shooting, and Close Combat. Move units, cast spells, shoot ranged weapons, and engage in melee combat.
Movement: Units move according to their movement characteristics. Terrain and other units can affect movement.
Magic: Use wizards to cast spells. Each spell requires dice rolls to succeed and can have various effects on the battlefield.
Shooting: Units with ranged weapons can shoot at enemy units. Use dice rolls to determine hits and damage.
Close Combat: Engage enemy units in melee combat. Resolve attacks with dice rolls, comparing attack and defense characteristics.
Morale: Units may need to take leadership tests based on combat results and other factors. Failing a leadership test can result in units fleeing.
Victory: Achieve scenario objectives or eliminate enemy forces to win the game.',
                'tags' => ['intermediate', 'largescale', 'fantasy', 'competitive', 'dicedriven'],
            ],
            [
                'createdById' => 1,
                'name' => 'Warhammer 40.000',
                'description' => 'Description:
Warhammer 40,000 is a tabletop miniatures game set in a dystopian sci-fi universe. Players command armies of various factions, including Space Marines, Orks, Eldar, and Tyranids. The game combines strategic movement, ranged and melee combat, and special abilities to simulate battles in a grim, war-torn future.

Rules:
Setup: Choose a scenario or create one. Set up the battlefield with terrain and objectives. Deploy forces according to scenario rules.
Turn Sequence: Players take turns performing phases in a specific order. Phases include Movement, Psychic, Shooting, Charge, Fight, and Morale.
Movement: Move units according to their movement characteristics. Terrain and other units can affect movement.
Psychic: Use psykers to cast psychic powers. Each power requires dice rolls to succeed and can have various effects on the battlefield.
Shooting: Units with ranged weapons can shoot at enemy units. Use dice rolls to determine hits, wounds, and saves.
Charge: Declare charges and move units into melee range of enemy units.
Fight: Engage enemy units in melee combat. Resolve attacks with dice rolls, comparing attack and defense characteristics.
Morale: Units may need to take morale tests based on combat results and other factors. Failing a morale test can result in units losing additional models or fleeing.
Victory: Achieve scenario objectives or eliminate enemy forces to win the game.',
                'tags' => ['hard', 'largescale', 'scifi', 'competitive'],
            ],
        ];
        foreach ($games as $index => $game) {
            $createdBy = $this->getReference('user_' . $game['createdById'] ?? 1);
            $newGame = new GameSystem();
            $newGame->setCreatedBy($createdBy);
            $newGame->setName($game['name']);
            $newGame->setDescription($game['description']);
            $newGame->setShortDescription($game['shortDescription'] ?? null);
            foreach ($game['tags'] as $tag) {
                $tagFound = $this->getReference($tag);
                $newGame->addTag($tagFound);
            }
            $manager->persist($newGame);
            $this->addReference(strtolower(str_replace([' ', '.'], '', $game['name'])), $newGame);
        }

        $manager->flush();
    }
}
