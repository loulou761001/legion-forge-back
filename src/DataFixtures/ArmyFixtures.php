<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Army;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class ArmyFixtures extends Fixture implements DependentFixtureInterface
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
        ];
    }

    public function load(ObjectManager $manager): void
    {
        $armies = [
            [
                'createdById' => 1,
                'name' => 'The Red Legion',
                'description' => 'A fierce army known for their relentless bravery and crimson armor.',
                'gameSystemId' => 1,
                'shortDescription' => 'Relentless and brave with crimson armor.',
            ],
            [
                'createdById' => 1,
                'name' => 'Shadow Assassins',
                'description' => 'Stealthy and lethal, this army strikes from the shadows with unparalleled precision.',
                'gameSystemId' => 1,
                'shortDescription' => 'Stealthy and lethal.',
            ],
            [
                'createdById' => 1,
                'name' => 'Golden Knights',
                'description' => 'Elite warriors clad in golden armor, known for their honor and valor.',
                'gameSystemId' => 1,
                'shortDescription' => 'Elite warriors in golden armor.',
            ],
            [
                'createdById' => 1,
                'name' => 'Frost Guardians',
                'description' => 'Defenders of the icy north, they wield frost magic and heavy armor.',
                'gameSystemId' => 1,
                'shortDescription' => 'Wielders of frost magic.',
            ],
            [
                'createdById' => 1,
                'name' => 'Desert Marauders',
                'description' => 'Nomadic warriors from the scorching deserts, masters of guerrilla warfare.',
                'gameSystemId' => 1,
                'shortDescription' => 'Nomadic guerrilla warriors.',
            ],
            [
                'createdById' => 1,
                'name' => 'Storm Bringers',
                'description' => 'An army that commands the power of storms, using lightning and thunder in battle.',
                'gameSystemId' => 1,
                'shortDescription' => 'Masters of lightning and thunder.',
            ],
            [
                'createdById' => 1,
                'name' => 'Ironclad Regiment',
                'description' => 'A heavily armored battalion with unmatched defensive capabilities.',
                'gameSystemId' => 1,
                'shortDescription' => 'Heavily armored and defensive.',
            ],
            [
                'createdById' => 1,
                'name' => 'Eagle Warriors',
                'description' => 'Aerial fighters with unmatched agility, known for their swift attacks.',
                'gameSystemId' => 1,
                'shortDescription' => 'Agile aerial fighters.',
            ],
            [
                'createdById' => 1,
                'name' => 'Fire Drakes',
                'description' => 'An army with fire-breathing dragons and flame-wielding soldiers.',
                'gameSystemId' => 1,
                'shortDescription' => 'Fire-breathing dragons and soldiers.',
            ],
            [
                'createdById' => 1,
                'name' => 'Mystic Enchanters',
                'description' => 'Magical army with powerful sorcerers and enchantresses.',
                'gameSystemId' => 1,
                'shortDescription' => 'Powerful sorcerers and enchantresses.',
            ],
            [
                'createdById' => 1,
                'name' => "Titan's Vanguard",
                'description' => 'Colossal warriors with immense strength and resilience.',
                'gameSystemId' => 1,
                'shortDescription' => 'Colossal and strong.',
            ],
            [
                'createdById' => 1,
                'name' => 'Forest Sentinels',
                'description' => 'Guardians of the forest, skilled in archery and nature magic.',
                'gameSystemId' => 1,
                'shortDescription' => 'Skilled archers with nature magic.',
            ],
            [
                'createdById' => 1,
                'name' => 'Sea Raiders',
                'description' => 'Pirate-like army that dominates the seas with their naval prowess.',
                'gameSystemId' => 1,
                'shortDescription' => 'Naval domination and piracy.',
            ],
            [
                'createdById' => 1,
                'name' => 'Crystal Defenders',
                'description' => 'Defenders who use crystal magic to protect their lands.',
                'gameSystemId' => 1,
                'shortDescription' => 'Crystal magic defenders.',
            ],
            [
                'createdById' => 1,
                'name' => 'Thunder Clan',
                'description' => 'A tribe that harnesses the power of thunder and lightning.',
                'gameSystemId' => 1,
            ],
            [
                'createdById' => 1,
                'name' => 'Night Stalkers',
                'description' => 'An army of nocturnal fighters, deadly in the cover of darkness.',
                'gameSystemId' => 1,
                'shortDescription' => 'Deadly nocturnal fighters.',
            ],
            [
                'createdById' => 1,
                'name' => 'Sun Warriors',
                'description' => 'Warriors who draw power from the sun, with radiant weapons and armor.',
                'gameSystemId' => 1,
            ],
            [
                'createdById' => 1,
                'name' => 'Earth Shakers',
                'description' => 'An army that can manipulate the earth, causing tremors and earthquakes.',
                'gameSystemId' => 3,
                'shortDescription' => 'Manipulates earth and tremors.',
            ],
            [
                'createdById' => 5,
                'name' => 'Wind Rangers',
                'description' => 'Swift and agile warriors who command the power of the wind.',
                'gameSystemId' => 3,
                'shortDescription' => 'Swift wind commanders.',
            ],
            [
                'createdById' => 2,
                'name' => 'Ghost Legion',
                'description' => 'Phantom warriors who haunt battlefields, striking fear into their enemies.',
                'gameSystemId' => 3,
            ],
            [
                'createdById' => 1,
                'name' => 'Steel Wolves',
                'description' => 'Ferocious fighters with the strength and cunning of wolves.',
                'gameSystemId' => 3,
            ],
            [
                'createdById' => 4,
                'name' => 'Venom Blades',
                'description' => 'An army of assassins using poison-tipped weapons.',
                'gameSystemId' => 2,
                'shortDescription' => 'Poison-armed assassins.',
            ],
            [
                'createdById' => 5,
                'name' => 'Phoenix Guard',
                'description' => 'Warriors who rise from the ashes, embodying the spirit of the phoenix.',
                'gameSystemId' => 2,
                'shortDescription' => 'Rise from ashes like phoenix.',
            ],
            [
                'createdById' => 1,
                'name' => 'Dragon Riders',
                'description' => 'Elite cavalry who ride dragons into battle, dominating the skies.',
                'gameSystemId' => 2,
            ],
        ];
        foreach ($armies as $army) {
//      $createdBy = $this->userRepository->find($army['createdById']);
            $createdBy = $this->getReference('user_' . $army['createdById']);
            $gameSystem = $this->getReference('game_' . $army['gameSystemId']);
            $newArmy = new Army();
            $newArmy->setCreatedBy($createdBy);
            $newArmy->setName($army['name']);
            $newArmy->setDescription($army['description']);
            $newArmy->setShortDescription($army['shortDescription'] ?? null);
            $newArmy->setGameSystem($gameSystem);
            $manager->persist($newArmy);
        }

        $manager->flush();
    }
}
