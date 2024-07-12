<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\User;
use App\Entity\Weapon;
use App\Entity\WeaponStat;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @extends ServiceEntityRepository<Weapon>
 */
class WeaponRepository extends ServiceEntityRepository
{
    private $serializer;
    private StatRepository $statRepository;
    private WeaponStatRepository $weaponStatRepository;
    private SpecialRuleRepository $ruleRepository;

    public function __construct(ManagerRegistry $registry, SerializerInterface $serializer, StatRepository $statRepository, WeaponStatRepository $weaponStatRepository, SpecialRuleRepository $ruleRepository)
    {
        parent::__construct($registry, Weapon::class);
        $this->serializer = $serializer;
        $this->statRepository = $statRepository;
        $this->ruleRepository = $ruleRepository;
        $this->weaponStatRepository = $weaponStatRepository;
    }

    public function createWeapon($data, User $user): Weapon
    {
        $newWeapon = new Weapon();
        $newWeapon->setCreatedBy($user);
        $newWeapon->setName($data['name']);
        $newWeapon->setGame($data['game']);
        $newWeapon->setDescription($data['description'] ?? null);
        foreach ($data['stats'] as $stat) {
            $newWeaponStat = new WeaponStat();
            $newWeaponStat->setWeapon($newWeapon);
            $newWeaponStat->setValue($stat['value']);
            $statFound = $this->statRepository->find($stat['statId']);
            $newWeaponStat->setStat($statFound);
            $newWeapon->addWeaponStat($newWeaponStat);
            $this->weaponStatRepository->save($newWeaponStat, true);
        }
        foreach ($data['specialRules'] as $rule) {
            $ruleFound = $this->ruleRepository->find($rule);
            $newWeapon->addRule($ruleFound);
        }
        $this->save($newWeapon, true);
        return $newWeapon;
    }

    public function save(Weapon $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getWeaponDetails($weapon)
    {
        $wpnObj = [
            'id' => $weapon->getId(),
            'name' => $weapon->getName(),
        ];
        foreach ($weapon->getStats() as $statIndex => $stat) {
            $wpnObj['stats'][$statIndex] = json_decode($this->serializer->serialize($stat, 'json', ['groups' => 'base_info']));
        }
        foreach ($weapon->getRules() as $ruleIndex => $rule) {
            $wpnObj['rules'][$ruleIndex] = json_decode($this->serializer->serialize($rule, 'json', ['groups' => 'base_info']));
        }
        return $wpnObj;
    }
}
