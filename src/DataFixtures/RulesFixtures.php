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
    $baRules = [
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

    $wh40kRules = [
      [
        'name' => 'They Shall Know No Fear',
        'description' => 'Units with this ability can re-roll failed Morale tests.',
        'type' => 'unit',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Synapse',
        'description' => 'Synapse creatures provide a Fearless aura to nearby units, preventing them from falling back.',
        'type' => 'unit',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Fleet',
        'description' => 'Units with Fleet can re-roll their charge rolls, making them more reliable in closing the distance with the enemy.',
        'type' => 'unit',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Feel No Pain',
        'description' => 'Units with Feel No Pain can ignore wounds on a 5+, providing increased durability.',
        'type' => 'unit',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Invulnerable Save',
        'description' => 'Units with an Invulnerable Save can ignore wounds even from high AP weapons, offering a specific save roll that cannot be negated.',
        'type' => 'unit',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Deep Strike',
        'description' => 'Units with Deep Strike can deploy directly onto the battlefield from reserves, appearing anywhere more than 9" away from enemy units.',
        'type' => 'unit',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Rapid Fire',
        'description' => 'Rapid Fire weapons can fire twice at half their maximum range, providing increased firepower at close distances.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Melta',
        'description' => 'Melta weapons are devastating against vehicles and heavy armor, inflicting additional damage when within half range.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Plasma',
        'description' => 'Plasma weapons are high-energy guns that can be supercharged to increase their strength and damage, but risk overheating and harming the user.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Heavy',
        'description' => 'Heavy weapons have greater range and firepower but suffer a penalty to hit rolls if the firing unit moved during its turn.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Assault',
        'description' => 'Assault weapons can be fired even after advancing, providing increased mobility and firepower at the cost of accuracy.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Melee',
        'description' => 'Melee weapons get a charge bonus (+d3 attacks) when attacking after moving.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
      [
        'name' => 'Sniper',
        'description' => 'Sniper weapons can target characters even if they are not the closest enemy unit, making them effective at eliminating key enemy leaders.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammer40000',
      ],
    ];

    $wfbRules = [
      [
        'name' => 'Two-Handed',
        'description' => 'This weapon requires both hands to wield, making it more powerful but leaving the user unable to carry a shield or secondary weapon.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Armour-Piercing',
        'description' => 'Weapons with this attribute can penetrate armor more effectively, reducing the effectiveness of enemy armor against attacks.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'High Accuracy',
        'description' => 'This weapon has enhanced accuracy, making it easier to hit targets at range.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Versatile',
        'description' => 'A versatile weapon that can be used effectively in multiple types of combat, both offensive and defensive.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Reach',
        'description' => 'Weapons with this attribute provide the user with an extended reach, allowing them to strike from a greater distance.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Quick',
        'description' => 'A weapon that is quick and easy to use, providing a speed advantage in combat.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Charge Bonus',
        'description' => 'This weapon grants a bonus to attacks made while charging, making it especially effective in mounted or aggressive assaults.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Ranged',
        'description' => 'Weapons with this attribute can attack from a distance, rather than being limited to close combat.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
      [
        'name' => 'Magic',
        'description' => 'Weapons with this attribute are imbued with magical powers, allowing them to deal magic damage and possibly cast spells.',
        'type' => 'weapon',
        'createdById' => 1,
        'gameId' => 'warhammerfantasybattles',
      ],
    ];

    $rules = array_merge($baRules, $wh40kRules, $wfbRules);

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
      $this->addReference('rule_' . $rule['gameId'] . '_' . strtolower(str_replace([' ', '.', '/', '-', '(', ')'], '', $rule['name'])), $newRule);
    }

    $manager->flush();
  }
}
