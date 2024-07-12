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
                'name' => 'Wehrmacht',
                'description' => "The Wehrmacht was the unified armed forces of Nazi Germany from 1935 to 1945. It consisted of the Heer (army), Kriegsmarine (navy), and Luftwaffe (air force). The Wehrmacht played a central role in World War II, executing Germany's military campaigns across Europe and beyond. Known for its initial rapid conquests using Blitzkrieg tactics, the Wehrmacht was a formidable force, although it ultimately faced defeat and dissolution at the war's end.",
                'gameSystemId' => 'boltaction',
                'shortDescription' => 'German armed forces of World War 2.',
                'tags' => [
                    'balanced',
                    'infantry',
                    'armor',
                    'aircraft',
                    'artillery',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'US Army',
                'description' => 'The US Army was a key component of the Allied forces during World War II, fighting in multiple theaters including Europe, Africa, and the Pacific. Known for its logistical capabilities, technological advancements, and effective strategies, the US Army played a crucial role in defeating the Axis powers and liberating occupied territories.',
                'gameSystemId' => 'boltaction',
                'shortDescription' => 'United States armed forces of World War 2.',
                'tags' => [
                    'balanced',
                    'infantry',
                    'armor',
                    'aircraft',
                    'artillery',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'Soviet Army',
                'description' => "The Soviet Army, also known as the Red Army, was the military force of the Soviet Union during World War II. It played a decisive role on the Eastern Front, engaging in large-scale battles such as Stalingrad and Kursk. The Soviet Army's resilience and massive offensives were instrumental in the eventual defeat of Nazi Germany.",
                'gameSystemId' => 'boltaction',
                'shortDescription' => 'Soviet Union armed forces of World War 2.',
                'tags' => [
                    'horde',
                    'infantry',
                    'armor',
                    'artillery',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'Japanese Army',
                'description' => "The Japanese Army, part of the Imperial Japanese Armed Forces, was a major Axis power during World War II. It conducted extensive campaigns throughout Asia and the Pacific, known for its initial successes and aggressive tactics. The Japanese Army's involvement included significant battles such as Pearl Harbor and Iwo Jima.",
                'gameSystemId' => 'boltaction',
                'shortDescription' => 'Imperial Japanese armed forces of World War 2.',
                'tags' => [
                    'meleefocused',
                    'infantry',
                    'guerrilla',
                    'artillery',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'British Army',
                'description' => 'The British Army was a principal Allied force during World War II, fighting in various theaters including Europe, Africa, and Asia. Renowned for its resilience during the Battle of Britain and its contributions to the D-Day landings, the British Army played a key role in the eventual victory over the Axis powers.',
                'gameSystemId' => 'boltaction',
                'shortDescription' => 'British armed forces of World War 2.',
                'tags' => [
                    'balanced',
                    'infantry',
                    'armor',
                    'aircraft',
                    'artillery',
                ],
            ],

            [
                'createdById' => 2,
                'name' => 'The Empire',
                'description' => "
The army of the Empire in Warhammer Fantasy Battle represents the heart of human civilization in a world beset by dark magic and monstrous threats. Led by valiant generals and supported by formidable artillery, knights, and skilled wizards, the Empire's forces are united in defense of their lands and the Emperor's rule. With a blend of disciplined infantry and powerful war machines, the Empire stands as a bulwark against chaos and tyranny, ready to face any adversary in the name of Sigmar and the Empire.",
                'gameSystemId' => 'warhammerfantasybattles',
                'shortDescription' => 'The army of the Empire, strong in artillery and other machines.',
                'tags' => [
                    'balanced',
                    'infantry',
                    'armor',
                    'artillery',
                ],
            ],
            [
                'createdById' => 2,
                'name' => 'Orcs',
                'description' => 'The Orc army in Warhammer Fantasy Battle embodies brute strength and savagery. Led by brutal Warbosses and bolstered by hordes of fierce warriors and monstrous creatures, Orcs thrive on warfare and plunder. Their ranks include savage infantry, fearsome cavalry, and massive war machines, all united by a love of battle and a disdain for weakness.',
                'gameSystemId' => 'warhammerfantasybattles',
                'shortDescription' => 'Barbaric and powerful Orcs, renowned for their strength and aggression.',
                'tags' => [
                    'horde',
                    'meleefocused',
                    'guerrilla',
                ],
            ],
            [
                'createdById' => 2,
                'name' => 'Bretonians',
                'description' => 'The Bretonian army in Warhammer Fantasy Battle epitomizes chivalry and honor. Led by noble Knights and revered Lords, the Bretonians wield lance and sword in the name of their feudal lords and the Lady of the Lake. Their armies consist of gallant knights, skilled archers, and loyal men-at-arms, all united in the pursuit of glory and the defense of Bretonnia.',
                'gameSystemId' => 'warhammerfantasybattles',
                'shortDescription' => 'Noble and chivalrous Bretonian knights, masters of mounted combat.',
                'tags' => [
                    'elite',
                    'meleefocused',
                    'religious',
                ],
            ],
            [
                'createdById' => 2,
                'name' => 'Tomb Kings',
                'description' => 'The Undead army in Warhammer Fantasy Battle is an unholy force risen from the grave. Commanded by powerful Necromancers and ancient Vampire Lords, the Undead march with relentless determination. Their ranks include skeletal warriors, fearsome monsters, and necromantic magic that twists and corrupts. Bound by dark magic and a thirst for vengeance, the Undead seek to spread death and despair across the world.',
                'gameSystemId' => 'warhammerfantasybattles',
                'shortDescription' => 'Terrifying Undead creatures, raised from the dead to serve their dark masters.',
                'tags' => [
                    'undead',
                    'magic',
                    'mystical',
                ],
            ],
            [
                'createdById' => 2,
                'name' => 'Chaos Warriors',
                'description' => 'The Chaos Warriors army in Warhammer Fantasy Battle embodies the malevolent power of the Dark Gods. Led by ruthless Chaos Lords and empowered by chaotic magic, the Warriors of Chaos are relentless in their pursuit of destruction. Their ranks include mutated warriors, daemonic beasts, and twisted sorcerers, all sworn to bring about the apocalypse and plunge the world into eternal darkness.',
                'gameSystemId' => 'warhammerfantasybattles',
                'shortDescription' => 'Corrupted and formidable Chaos Warriors, agents of destruction and chaos.',
                'tags' => [
                    'elite',
                    'meleefocused',
                    'magic',
                ],
            ],

            [
                'createdById' => 1,
                'name' => 'Space Marines',
                'description' => "The Space Marines in Warhammer 40,000 are genetically enhanced superhuman warriors, each a member of one of the Imperium's elite chapters. Clad in power armor and wielding advanced weaponry, Space Marines are the Emperor's finest defenders against the myriad threats of the galaxy. They are renowned for their unwavering loyalty, combat prowess, and specialized tactics, often deployed on the deadliest fronts of the Imperium's eternal war against heresy, xenos, and chaos.",
                'gameSystemId' => 'warhammer40000',
                'shortDescription' => 'Mighty warriors of the Emperor, very strong infantry.',
                'tags' => [
                    'balanced',
                    'infantry',
                    'armor',
                    'aircraft',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'Orks',
                'description' => 'Orks in Warhammer 40,000 are brutal and warlike creatures, thriving on violence and chaos. Known for their reckless aggression and crude technology, Orks form massive WAAAGH!s led by powerful Warbosses. They revel in battle, using sheer numbers, ramshackle vehicles, and brutal melee combat to overwhelm their enemies. Orks believe might makes right, and their constant warring drives them to conquer and loot across the galaxy.',
                'gameSystemId' => 'warhammer40000',
                'shortDescription' => 'Savage and brutal Orks, driven by their love of fighting and conquest.',
                'tags' => [
                    'horde',
                    'meleefocused',
                    'guerrilla',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'Tau',
                'description' => 'The Tau in Warhammer 40,000 are a technologically advanced alien race united under the Greater Good ideology. Led by the Ethereals and supported by advanced battlesuits and powerful weaponry, the Tau seek to expand their empire through diplomacy and military might. Their armies include highly trained Fire Warriors, versatile battlesuits, and formidable battleships, all coordinated with precision and tactical acumen.',
                'gameSystemId' => 'warhammer40000',
                'shortDescription' => 'The Tau, a technologically advanced alien race focused on expansion and diplomacy.',
                'tags' => [
                    'hightech',
                    'rangefocused',
                    'alien',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'Imperial Guard',
                'description' => "The Imperial Guard in Warhammer 40,000 comprises countless human soldiers enlisted to defend the Imperium. Often referred to as the Astra Militarum, they are deployed in vast numbers, supported by tanks, artillery, and air support. The Imperial Guard fights relentlessly against threats ranging from alien invaders to traitorous heretics, often serving as the backbone of the Imperium's defenses across countless warzones.",
                'gameSystemId' => 'warhammer40000',
                'shortDescription' => 'The Imperial Guard, the vast human armies of the Imperium, deployed in massive numbers.',
                'tags' => [
                    'infantry',
                    'armor',
                    'horde',
                    'aircraft',
                ],
            ],
            [
                'createdById' => 1,
                'name' => 'Chaos Space Marines',
                'description' => "Chaos Space Marines in Warhammer 40,000 are corrupted Astartes who have turned from the Emperor's light to serve the malevolent Chaos Gods. Clad in twisted power armor and wielding dark weapons empowered by chaos, they are relentless in their quest for power and glory. Led by powerful Chaos Lords and Chaos Sorcerers, these traitorous warriors bring devastation and corruption wherever they go, spreading chaos and destruction across the galaxy.",
                'gameSystemId' => 'warhammer40000',
                'shortDescription' => 'Corrupted and malevolent Chaos Space Marines, sworn enemies of the Imperium.',
                'tags' => [
                    'elite',
                    'meleefocused',
                    'magic',
                ],
            ],
        ];
        foreach ($armies as $army) {
            $createdBy = $this->getReference('user_' . $army['createdById']);
            $gameSystem = $this->getReference($army['gameSystemId']);
            $newArmy = new Army();
            foreach ($army['tags'] as $tag) {
                $tagFound = $this->getReference($tag);
                $newArmy->addTag($tagFound);
            }
            $newArmy->setCreatedBy($createdBy);
            $newArmy->setName($army['name']);
            $newArmy->setDescription($army['description']);
            $newArmy->setShortDescription($army['shortDescription'] ?? null);
            $newArmy->setGameSystem($gameSystem);
            $manager->persist($newArmy);
            $this->addReference(strtolower(str_replace([' ', '.'], '', $newArmy->getName())), $newArmy);
        }

        $manager->flush();
    }
}
