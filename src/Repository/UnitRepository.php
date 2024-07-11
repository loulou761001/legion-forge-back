<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Unit;
use App\Entity\UnitWeapon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @extends ServiceEntityRepository<Unit>
 */
class UnitRepository extends ServiceEntityRepository
{
    private $serializer;
    private $weaponRepository;
    private $unitWeaponRepository;
    private $specialRuleRepository;

    public function __construct(ManagerRegistry $registry, SerializerInterface $serializer, WeaponRepository $weaponRepository, UnitWeaponRepository $unitWeaponRepository, SpecialRuleRepository $specialRuleRepository)
    {
        parent::__construct($registry, Unit::class);
        $this->serializer = $serializer;
        $this->weaponRepository = $weaponRepository;
        $this->unitWeaponRepository = $unitWeaponRepository;
        $this->specialRuleRepository = $specialRuleRepository;
    }

    public function createUnit($data, $user): Unit
    {
        $newUnit = new Unit();
        $newUnit->setName($data['name']);
        if (isset($data['description'])) {
            $newUnit->setDescription($data['description']);
        }
        $newUnit->setModelCount(intval($data['modelCount']));
        $newUnit->setHq($data['isHq']);
        $newUnit->setPointsCost(intval($data['pointsCost']));
        $newUnit->setCreatedBy($user);
        $newUnit->setArmy($data['army']);
        $unitWeapons = [];
        foreach ($data['weapons'] as $weaponQuantity) {
            $weaponId = $weaponQuantity['weaponId'];
            $quantity = $weaponQuantity['quantity'];
            $weapon = $this->weaponRepository->find($weaponId);
            for ($i = 0; $i < $quantity; $i++) {
                $newUnitWeapon = new UnitWeapon();
                $newUnitWeapon->setWeapon($weapon);
                $newUnitWeapon->setUnit($newUnit);
                $unitWeapons[] = $newUnitWeapon;
            }
        }
        foreach ($unitWeapons as $unitWeapon) {
            $unitWeapon->setUnit($newUnit);
            $this->unitWeaponRepository->save($unitWeapon, true);
            $newUnit->addUnitWeapon($unitWeapon);
        }
        foreach ($data['specialRules'] as $specialRule) {
            $ruleFound = $this->specialRuleRepository->find($specialRule);
            if ($ruleFound !== null) {
                $newUnit->addSpecialRule($ruleFound);
            }
        }

        $this->save($newUnit, true);
        return $newUnit;
    }

    public function save(Unit $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }

    public function getUnitDetails(int $unitId)
    {
        $unitFound = $this->find($unitId);
        $unitObj = json_decode($this->serializer->serialize($unitFound, 'json', ['groups' => 'details_info']));
        foreach ($unitFound->getWeapons() as $weaponIndex => $weapon) {
            $unitObj->weapons[$weaponIndex] = $this->weaponRepository->getWeaponDetails($weapon);
        }

        return $unitObj;
    }

    private function getIdNumberFromString(string $idString): int
    {
        $idExploded = explode('/', $idString);
        return intval(end($idExploded));
    }
}
