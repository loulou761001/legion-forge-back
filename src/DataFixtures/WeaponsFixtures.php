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
    $baWeapons = [
      [
        'gameId' => 'boltaction',
        'name' => 'Lee-Enfield Rifle',
        'description' => 'Standard-issue bolt-action rifle used by British infantry, reliable and effective at medium Range.',
        'stats' => [
          'range' => 24,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['rapidfire', 'assault'],
        'name' => 'Thompson Submachine Gun',
        'description' => 'American submachine gun known for its rate of fire and compact design, used in close quarters combat.',
        'stats' => [
          'range' => 12,
          'attack' => 2, // Two shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['rapidfire', 'assault'],
        'name' => 'MP-40 Submachine Gun',
        'description' => 'German submachine gun known for its accuracy and compact design, used in close quarters combat.',
        'stats' => [
          'range' => 12,
          'attack' => 2, // Two shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['rapidfire', 'assault'],
        'name' => 'PPSh-41 Submachine Gun',
        'description' => 'Soviet submachine gun with a high-capacity drum magazine, favored for its rapid-fire capability.',
        'stats' => [
          'range' => 12,
          'attack' => 3, // Three shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'MG 42 Machine Gun',
        'description' => 'German machine gun renowned for its high rate of fire, often mounted on tripod for stability.',
        'stats' => [
          'range' => 36,
          'attack' => 4, // Four shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Type 99 LMG',
        'description' => 'Japanese light machine gun with a distinctive top-mounted magazine, providing sustained fire support.',
        'stats' => [
          'range' => 30,
          'attack' => 3, // Three shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'PIAT (Projector, Infantry, Anti Tank)',
        'rules' => ['armourpiercingap'],
        'description' => 'British anti-tank weapon, fired by infantry to immobilize and destroy armored vehicles.',
        'stats' => [
          'range' => 12,
          'attack' => 1,
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Panzerfaust',
        'rules' => ['armourpiercingap'],
        'description' => 'German disposable anti-tank weapon, used by infantry to engage armored targets at close Range.',
        'stats' => [
          'range' => 6,
          'attack' => 1,
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Bazooka M1',
        'rules' => ['armourpiercingap'],
        'description' => 'American shoulder-fired anti-tank rocket launcher, effective against armored vehicles.',
        'stats' => [
          'range' => 12,
          'attack' => 1,
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Karabiner 98k',
        'description' => 'Standard-issue bolt-action rifle of the German Wehrmacht, known for its accuracy and reliability.',
        'stats' => [
          'range' => 30,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['sniper'],
        'name' => 'Scoped Karabiner 98k',
        'description' => 'Standard-issue bolt-action rifle of the German Wehrmacht, known for its accuracy and reliability.',
        'stats' => [
          'range' => 36,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Mosin-Nagant M91/30',
        'description' => 'Soviet bolt-action rifle widely used by infantry and snipers, effective at long Ranges.',
        'stats' => [
          'range' => 30,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['sniper'],
        'name' => 'Scoped Mosin-Nagant M91/30',
        'description' => 'Soviet bolt-action rifle widely used by infantry and snipers, effective at long Ranges.',
        'stats' => [
          'range' => 36,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Type 38 Arisaka',
        'description' => 'Japanese bolt-action rifle, sturdy and durable, favored for its reliability in harsh conditions.',
        'stats' => [
          'range' => 30,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['sniper'],
        'name' => 'Scoped Type 38 Arisaka',
        'description' => 'Japanese bolt-action rifle, sturdy and durable, favored for its reliability in harsh conditions.',
        'stats' => [
          'range' => 36,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'M1 Garand',
        'description' => 'American semi-automatic rifle, known for its distinctive "ping" sound when the clip is ejected after the last shot.',
        'stats' => [
          'range' => 30,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'rules' => ['sniper'],
        'name' => 'Scoped Springfield Rifle',
        'description' => 'American bolt-action rifle, mostly used by snipers.',
        'stats' => [
          'range' => 36,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'M1 Carbine',
        'description' => 'American semi-automatic carbine, lighter than its rifle counterpart, and often issued to paratroopers.',
        'stats' => [
          'range' => 26,
          'attack' => 2, // Single shot
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'Bren Light Machine Gun',
        'description' => 'British light machine gun, favored for its accuracy and ease of use, capable of sustained fire.',
        'stats' => [
          'range' => 30,
          'attack' => 3, // Three shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'FG 42',
        'description' => 'German automatic rifle with a selective-fire capability, designed for paratroopers for its compact size and firepower.',
        'stats' => [
          'range' => 36,
          'attack' => 2, // Two shots in a burst
        ],
      ],
      [
        'gameId' => 'boltaction',
        'name' => 'BAR',
        'description' => 'The Browning Automatic Rifle (BAR) is a family of American automatic rifles and machine guns used by the United States and numerous other countries during the 20th century.',
        'stats' => [
          'range' => 34,
          'attack' => 2, // Two shots in a burst
        ],
      ],
    ];

    $w40kWeapons = [
      [
        'gameId' => 'warhammer40000',
        'name' => 'Boltgun',
        'description' => 'Standard-issue weapon of the Space Marines, firing explosive bolts with deadly accuracy.',
        'rules' => ['rapidfire'],
        'stats' => [
          'range' => 24,
          'attack' => 2, // Two shots at half range
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Plasma Gun',
        'description' => 'A high-energy weapon capable of supercharging its shots for increased damage at the risk of overheating.',
        'rules' => ['plasma'],
        'stats' => [
          'range' => 24,
          'attack' => 1, // Single shot, can be supercharged
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Meltagun',
        'description' => 'A weapon designed to destroy heavily armored targets, causing additional damage at close range.',
        'rules' => ['melta'],
        'stats' => [
          'range' => 12,
          'attack' => 1, // Single shot, extra damage at half range
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Lasgun',
        'description' => 'The standard weapon of the Imperial Guard, known for its reliability and ease of use.',
        'rules' => ['rapidfire'],
        'stats' => [
          'range' => 24,
          'attack' => 1, // Single shot, two shots at half range
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Heavy Bolter',
        'description' => 'A heavy weapon with a high rate of fire, effective against infantry and light vehicles.',
        'rules' => ['heavy'],
        'stats' => [
          'range' => 36,
          'attack' => 3, // Three shots
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Storm Bolter',
        'description' => 'A double-barreled bolt weapon that can fire a higher volume of shots.',
        'rules' => ['rapidfire'],
        'stats' => [
          'range' => 24,
          'attack' => 4, // Four shots at half range
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Flamer',
        'description' => 'A short-range weapon that projects a cone of fire, hitting multiple targets with ease.',
        'rules' => ['assault'],
        'stats' => [
          'range' => 8,
          'attack' => 4, // Variable number of shots
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Sniper Rifle',
        'description' => 'A precision weapon designed to eliminate key targets from long range.',
        'rules' => ['sniper'],
        'stats' => [
          'range' => 36,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Autocannon',
        'description' => 'A rapid-firing, high-caliber weapon effective against light vehicles and infantry.',
        'rules' => ['heavy'],
        'stats' => [
          'range' => 48,
          'attack' => 2, // Two shots
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Lascannon',
        'description' => 'A powerful laser weapon capable of penetrating the thickest armor.',
        'rules' => ['heavy'],
        'stats' => [
          'range' => 48,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Shuriken Catapult',
        'description' => 'The primary weapon of the Eldar, firing razor-sharp discs at high velocity.',
        'rules' => ['assault'],
        'stats' => [
          'range' => 12,
          'attack' => 2, // Two shots
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Gauss Flayer',
        'description' => 'The standard weapon of Necron Warriors, disassembling matter at a molecular level.',
        'rules' => ['rapidfire'],
        'stats' => [
          'range' => 24,
          'attack' => 1, // Single shot, two shots at half range
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Railgun',
        'description' => 'A Tau weapon that fires solid projectiles at extremely high velocities, penetrating the thickest armor.',
        'rules' => ['heavy'],
        'stats' => [
          'range' => 72,
          'attack' => 1, // Single shot
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Frag Grenade',
        'description' => 'Standard grenade used by Space Marines, effective against infantry.',
        'rules' => ['assault'],
        'stats' => [
          'range' => 6,
          'attack' => 5, // Variable number of hits
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Power Fist',
        'description' => 'A close-combat weapon that delivers devastating blows with the strength of its user amplified many times over.',
        'rules' => ['melee'],
        'stats' => [
          'range' => 1,
          'attack' => 6,
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Power Weapon',
        'description' => 'A weapon used by Space Marine officers, able to cut through most armor with ease.',
        'rules' => ['melee'],
        'stats' => [
          'range' => 2,
          'attack' => 5,
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Plasma Cannon',
        'description' => 'A heavy plasma weapon capable of supercharged shots for increased damage.',
        'rules' => ['heavy', 'plasma'],
        'stats' => [
          'range' => 36,
          'attack' => 6,
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Missile Launcher',
        'description' => 'A versatile heavy weapon capable of firing both frag and krak missiles.',
        'rules' => ['heavy'],
        'stats' => [
          'range' => 48,
          'attack' => 1,
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Chainsword',
        'description' => 'A close-combat weapon that shreds through flesh and armor with its rotating teeth.',
        'rules' => ['melee'],
        'stats' => [
          'range' => 2,
          'attack' => 4,
        ],
      ],
      [
        'gameId' => 'warhammer40000',
        'name' => 'Bolt Pistol',
        'description' => 'A smaller, one-handed version of the boltgun, used by Space Marines in close quarters.',
        'rules' => [],
        'stats' => [
          'range' => 12,
          'attack' => 1,
        ],
      ],
    ];

    $wfbWeapons = [
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Great Weapon',
        'description' => 'A massive weapon that delivers powerful, armor-piercing blows but is unwieldy to use.',
        'rules' => ['twohanded', 'armourpiercing'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 6,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Longbow',
        'description' => 'A powerful ranged weapon capable of shooting arrows over great distances.',
        'rules' => ['ranged', 'highaccuracy'],
        'stats' => [
          'magiccost' => 0,
          'range' => 30,
          'physicaldamage' => 4,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Sword',
        'description' => 'A balanced melee weapon favored by many warriors for its versatility.',
        'rules' => ['versatile'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 4,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Halberd',
        'description' => 'A pole weapon that combines the cutting power of an axe with the thrusting ability of a spear.',
        'rules' => ['twohanded', 'armourpiercing'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 5,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Crossbow',
        'description' => 'A ranged weapon that shoots bolts with great force, capable of penetrating armor.',
        'rules' => ['ranged'],
        'stats' => [
          'magiccost' => 0,
          'range' => 24,
          'physicaldamage' => 5,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Spear',
        'description' => 'A long weapon used for thrusting attacks, often giving the wielder the advantage of reach.',
        'rules' => ['reach'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 4,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Dagger',
        'description' => 'A short blade used in close combat, often as a secondary weapon.',
        'rules' => ['quick'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 2,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Handgun',
        'description' => 'A powerful firearm that shoots lead balls, effective at piercing armor.',
        'rules' => ['ranged', 'armourpiercing'],
        'stats' => [
          'magiccost' => 0,
          'range' => 24,
          'physicaldamage' => 6,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Axe',
        'description' => 'A chopping weapon that delivers powerful, cleaving strikes.',
        'rules' => ['armourpiercing'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 5,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Lance',
        'description' => 'A long spear used by mounted units, capable of delivering devastating charges.',
        'rules' => ['chargebonus'],
        'stats' => [
          'magiccost' => 0,
          'range' => 0,
          'physicaldamage' => 6,
          'magicdamage' => 0,
        ],
      ],
      [
        'gameId' => 'warhammerfantasybattles',
        'name' => 'Wyrmwood Staff',
        'description' => 'A magical staff imbued with the power of ancient wyrms, capable of unleashing destructive spells.',
        'rules' => ['magic'],
        'stats' => [
          'magiccost' => 10,
          'range' => 18,
          'physicaldamage' => 0,
          'magicdamage' => 8,
        ],
      ],
    ];

    $weapons = array_merge($baWeapons, $w40kWeapons, $wfbWeapons);

    foreach ($weapons as $weapon) {
      $createdBy = $this->getReference('user_' . 1);
      $game = $this->getReference($weapon['gameId']);
      $newWeapon = new Weapon();
      $newWeapon->setCreatedBy($createdBy);
      $newWeapon->setName($weapon['name']);
      $newWeapon->setDescription($weapon['description'] ?? null);
      $newWeapon->setGame($game);
      foreach ($weapon['stats'] as $stat => $value) {
        $ruleFound = $this->getReference('stat_' . $weapon['gameId'] . '_' . $stat);
        $newWeaponStat = new WeaponStat();
        $newWeaponStat->setWeapon($newWeapon);
        $newWeaponStat->setStat($ruleFound);
        $newWeaponStat->setValue($value);
        $manager->persist($newWeaponStat);
        $newWeapon->addWeaponStat($newWeaponStat);
      }

      if (isset($weapon['rules'])) {
        foreach ($weapon['rules'] as $rule) {
          $ruleFound = $this->getReference('rule_' . $weapon['gameId'] . '_' . $rule);
          $newWeapon->addRule($ruleFound);
        }
      }

      $manager->persist($newWeapon);
      $this->addReference(strtolower(str_replace([' ', '.', '/', '-'], '', $weapon['name'])), $newWeapon);
    }

    $manager->flush();
  }
}
