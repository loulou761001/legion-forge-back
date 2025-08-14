<?php

declare(strict_types=1);

namespace App\DataFixtures;

use App\Entity\Unit;
use App\Entity\UnitWeapon;
use App\Repository\UserRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class UnitFixtures extends Fixture implements DependentFixtureInterface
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
      WeaponsFixtures::class,
      RulesFixtures::class,
    ];
  }

  public function load(ObjectManager $manager): void
  {
    $empireUnits = [
      [
        'createdById' => 2,
        'gameId' => 'warhammerfantasybattles',
        'armyId' => 'theempire',
        'name' => 'Greatswords',
        'description' => 'Elite infantry wielding greatswords, known for their discipline and deadly melee prowess.',
        'modelCount' => 12,
        'isHq' => false,
        'pointsCost' => 200,
        'weapons' => [
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
          'greatweapon',
        ]
      ],
      [
        'createdById' => 2,
        'gameId' => 'warhammerfantasybattles',
        'armyId' => 'theempire',
        'name' => 'Imperial Cannon',
        'description' => 'Massive artillery piece crewed by skilled engineers, capable of devastating enemy formations.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 150,
      ],
      [
        'createdById' => 2,
        'gameId' => 'warhammerfantasybattles',
        'armyId' => 'theempire',
        'name' => 'Empire General',
        'description' => 'Inspiring leader of the Empire forces, skilled in both melee combat and tactical command.',
        'modelCount' => 1,
        'isHq' => true,
        'pointsCost' => 100,
        'weapons' => [
          'sword'
        ],
      ],
      [
        'createdById' => 2,
        'gameId' => 'warhammerfantasybattles',
        'armyId' => 'theempire',
        'name' => 'Handgunners',
        'description' => 'Ranged infantry armed with powerful handguns, effective at long range against armored foes.',
        'modelCount' => 15,
        'isHq' => false,
        'pointsCost' => 120,
        'weapons' => [
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun',
          'handgun', 'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
          'dagger',
        ]
      ],
      [
        'createdById' => 2,
        'gameId' => 'warhammerfantasybattles',
        'armyId' => 'theempire',
        'name' => 'Knightly Order',
        'description' => 'Heavy cavalry clad in full plate armor, charging into battle with lances and swords.',
        'modelCount' => 5,
        'isHq' => false,
        'pointsCost' => 250,
        'weapons' => [
          'lance',
          'lance',
          'lance',
          'lance',
          'lance',
        ]
      ],
      [
        'createdById' => 2,
        'gameId' => 'warhammerfantasybattles',
        'armyId' => 'theempire',
        'name' => 'Bright Wizard',
        'description' => 'Powerful fire-wielding wizard.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 250,
        'weapons' => [
          'wyrmwoodstaff'
        ]
      ],
    ];

    $spaceMarinesUnits = [
      [
        'gameId' => 'warhammer40000',
        'armyId' => 'spacemarines',
        'createdById' => 1,
        'name' => 'Tactical Squad',
        'description' => 'Versatile Space Marine squad equipped for various combat situations with bolters and grenades.',
        'modelCount' => 10,
        'isHq' => false,
        'pointsCost' => 200,
        'attributes' => ['andtheyshallknownofear'],
        'weapons' => [
          'boltgun',
          'boltgun',
          'boltgun',
          'boltgun',
          'boltgun',
          'boltgun',
          'boltgun',
          'boltgun',
          'boltgun',
          'heavybolter',
          'fraggrenade',
          'fraggrenade'
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'armyId' => 'spacemarines',
        'createdById' => 1,
        'name' => 'Terminator Squad',
        'description' => 'Indomitable veterans clad in Terminator armor, wielding storm bolters and power fists.',
        'modelCount' => 5,
        'isHq' => false,
        'pointsCost' => 300,
        'attributes' => ['andtheyshallknownofear', 'invulnerablesave'],
        'weapons' => [
          'stormbolter',
          'stormbolter',
          'stormbolter',
          'stormbolter',
          'autocannon',
          'powerfist',
          'powerfist',
          'powerfist',
          'powerfist',
          'powerfist',
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'armyId' => 'spacemarines',
        'createdById' => 1,
        'name' => 'Space Marine Captain',
        'description' => 'Heroic leader of the Space Marines, commanding respect and leading from the front lines.',
        'modelCount' => 1,
        'isHq' => true,
        'pointsCost' => 150,
        'attributes' => ['andtheyshallknownofear', 'invulnerablesave'],
        'weapons' => ['boltgun', 'powerweapon'],
      ],
      [
        'gameId' => 'warhammer40000',
        'armyId' => 'spacemarines',
        'createdById' => 1,
        'name' => 'Devastator Squad',
        'description' => 'Heavy weapons specialists providing fire support with plasma cannons and missile launchers.',
        'modelCount' => 5,
        'isHq' => false,
        'pointsCost' => 250,
        'attributes' => ['andtheyshallknownofear'],
        'weapons' => [
          'plasmacannon', 'missilelauncher',
          'boltgun',
          'boltgun',
          'boltgun'
        ]
        ,
      ],
      [
        'gameId' => 'warhammer40000',
        'armyId' => 'spacemarines',
        'createdById' => 1,
        'name' => 'Assault Squad',
        'description' => 'Close-combat specialists armed with jump packs, charging into battle with chainswords and bolt pistols.',
        'modelCount' => 10,
        'isHq' => false,
        'pointsCost' => 180,
        'attributes' => ['andtheyshallknownofear', 'jumpinfantry'],
        'weapons' => [
          'chainsword',
          'chainsword',
          'chainsword',
          'chainsword',
          'chainsword',
          'chainsword',
          'chainsword',
          'chainsword',
          'chainsword',
          'flamer',
          'boltpistol',
          'boltpistol',
          'boltpistol',
          'boltpistol',
          'boltpistol',
          'boltpistol',
          'boltpistol',
          'boltpistol',
          'boltpistol',
        ],
      ],
    ];


    $usUnits = [
      [
        'gameId' => 'boltaction',
        'armyId' => 'usarmy',
        'name' => 'Rifle Squad',
        'description' => 'Standard infantry squad armed with M1 Garand rifles, capable of effective fire at medium range.',
        'modelCount' => 12,
        'isHq' => false,
        'pointsCost' => 100,
        'weapons' => [
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'thompsonsubmachinegun',
          'bar',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'usarmy',
        'name' => 'Sherman Tank',
        'description' => 'Versatile medium tank with good armor and firepower, supporting infantry operations.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 300,
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'usarmy',
        'rules' => ['marksman'],
        'name' => 'American Sniper Team',
        'description' => 'Sharpshooter duo providing long-range precision fire to eliminate high-value targets.',
        'modelCount' => 2,
        'isHq' => false,
        'pointsCost' => 80,
        'weapons' => [
          'scopedspringfieldrifle',
          'm1garand',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'usarmy',
        'name' => 'Paratrooper Squad',
        'description' => 'Elite airborne infantry equipped with submachine guns, deployed behind enemy lines.',
        'modelCount' => 10,
        'isHq' => false,
        'pointsCost' => 150,
        'weapons' => [
          'm1garand',
          'm1garand',
          'm1garand',
          'm1garand',
          'm1carbine',
          'm1carbine',
          'm1carbine',
          'thompsonsubmachinegun',
          'thompsonsubmachinegun',
          'bar',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'usarmy',
        'name' => 'Bazooka Team',
        'description' => 'Anti-tank specialists armed with powerful bazookas, capable of disabling enemy armor.',
        'modelCount' => 3,
        'isHq' => false,
        'pointsCost' => 120,
        'weapons' => [
          'm1carbine',
          'm1carbine',
          'thompsonsubmachinegun',
          'bazookam1',
        ],
      ],
    ];

    $germanUnits = [
      [
        'gameId' => 'boltaction',
        'armyId' => 'wehrmacht',
        'name' => 'Grenadier Squad',
        'description' => 'Versatile infantry squad armed with Karabiner 98k rifles, executing combined arms tactics effectively.',
        'modelCount' => 12,
        'isHq' => false,
        'pointsCost' => 90,
        'weapons' => [
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'karabiner98k',
          'mp40submachinegun',
          'mg42machinegun',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'wehrmacht',
        'name' => 'Panzer IV Tank',
        'description' => 'Main battle tank armed with a potent 75mm gun and formidable frontal armor, leading German armored thrusts.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 300,
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'wehrmacht',
        'rules' => ['marksman'],
        'name' => 'German Sniper Team',
        'description' => 'Expert marksmen providing precise long-range fire, eliminating enemy officers and key targets.',
        'modelCount' => 2,
        'isHq' => false,
        'pointsCost' => 80,
        'weapons' => [
          'scopedkarabiner98k',
          'karabiner98k',
        ],

      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'wehrmacht',
        'name' => 'Sturmgeschütz III Assault Gun',
        'description' => 'Assault gun with a powerful 75mm gun, designed for direct fire support against infantry and armored targets.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 250,
      ],
    ];

    $japUnits = [
      [
        'gameId' => 'boltaction',
        'armyId' => 'japanesearmy',
        'name' => 'Imperial Infantry Squad',
        'description' => 'Determined infantry squad equipped with Arisaka rifles, defending their positions with fierce tenacity.',
        'modelCount' => 15,
        'isHq' => false,
        'pointsCost' => 70,
        'weapons' => [
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type99lmg',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'japanesearmy',
        'name' => 'Type 97 Chi-Ha Tank',
        'description' => 'Medium tank with sufficient armor and a reliable 47mm gun, supporting Japanese ground operations.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 200,
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'japanesearmy',
        'rules' => ['marksman'],
        'name' => 'Japanese Sniper Team',
        'description' => 'Stealthy sharpshooters providing lethal precision fire, picking off high-priority enemy targets.',
        'modelCount' => 2,
        'isHq' => false,
        'pointsCost' => 90,
        'weapons' => [
          'scopedtype38arisaka',
          'type38arisaka',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['fanatical'],
        'armyId' => 'japanesearmy',
        'name' => 'Kamikaze Infantry',
        'description' => 'Fanatical soldiers armed with grenades and swords, making suicidal charges against enemy positions.',
        'modelCount' => 10,
        'isHq' => false,
        'pointsCost' => 120,
        'weapons' => [
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
          'type38arisaka',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'japanesearmy',
        'name' => 'Ha-Go Light Tank',
        'description' => 'Fast and maneuverable light tank armed with a 37mm gun, ideal for reconnaissance and flanking maneuvers.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 150,
      ],
    ];

    $sovUnits = [
      [
        'gameId' => 'boltaction',
        'armyId' => 'sovietarmy',
        'name' => 'Conscript Squad',
        'description' => 'Basic infantry squad armed with Mosin-Nagant rifles, overwhelming enemy positions with sheer numbers.',
        'modelCount' => 20,
        'isHq' => false,
        'pointsCost' => 80,
        'weapons' => [
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'mosinnagantm9130',
          'ppsh41submachinegun',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'sovietarmy',
        'name' => 'T-34 Tank',
        'description' => 'Iconic medium tank with sloped armor and a reliable 76mm gun, leading Soviet armored assaults.',
        'modelCount' => 1,
        'isHq' => false,
        'pointsCost' => 250,
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'sovietarmy',
        'name' => 'Commissar',
        'description' => 'Political officer enforcing discipline and inspiring nearby troops with unshakeable resolve.',
        'modelCount' => 1,
        'isHq' => true,
        'pointsCost' => 70,
        'weapons' => [
          'ppsh41submachinegun',
        ],
      ],
      [
        'gameId' => 'boltaction',
        'armyId' => 'sovietarmy',
        'rules' => ['marksman'],
        'name' => 'Soviet Sniper Team',
        'description' => 'Deadly sharpshooters providing critical long-range support, targeting enemy officers and specialists.',
        'modelCount' => 2,
        'isHq' => false,
        'pointsCost' => 100,
        'weapons' => [
          'scopedmosinnagantm9130',
          'mosinnagantm9130',
        ],
      ],
    ];

    $units = array_merge($empireUnits, $spaceMarinesUnits, $usUnits, $germanUnits, $sovUnits, $japUnits);
    foreach ($units as $unit) {
      $createdBy = $this->getReference(isset($unit['createdById']) ? 'user_' . $unit['createdById'] : 'user_1');
      $army = $this->getReference($unit['armyId']);
      $newUnit = new Unit();
      $newUnit->setCreatedBy($createdBy);
      $newUnit->setName($unit['name']);
      $newUnit->setModelCount($unit['modelCount']);
      $newUnit->setPointsCost($unit['pointsCost']);
      $newUnit->setDescription($unit['description'] ?? null);
      $newUnit->setArmy($army);
      $newUnit->setHq($unit['isHq'] ?? false);
      if (isset($unit['weapons'])) {
        foreach ($unit['weapons'] as $weapon) {
          $newUnitWeapon = new UnitWeapon();
          $weaponFound = $this->getReference($weapon);
          $newUnitWeapon->setUnit($newUnit);
          $newUnitWeapon->setWeapon($weaponFound);
          $manager->persist($newUnitWeapon);
          $newUnit->addUnitWeapon($newUnitWeapon);
        }
      }

      if (isset($unit['rules'])) {
        foreach ($unit['rules'] as $rule) {
          $ruleFound = $this->getReference('rule_' . $unit['gameId'] . '_' . $rule);
          $newUnit->addSpecialRule($ruleFound);
        }
      }

      $manager->persist($newUnit);
    }

    $manager->flush();
  }
}
