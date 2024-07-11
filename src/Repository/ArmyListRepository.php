<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\ArmyList;
use App\Entity\UnitList;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<ArmyList>
 */
class ArmyListRepository extends ServiceEntityRepository
{
    private UnitRepository $unitRepository;
    private UnitListRepository $unitListRepository;

    public function __construct(ManagerRegistry $registry, UnitRepository $unitRepository, UnitListRepository $unitListRepository)
    {
        parent::__construct($registry, ArmyList::class);
        $this->unitRepository = $unitRepository;
        $this->unitListRepository = $unitListRepository;
    }

    public function createList($data, $user): ArmyList
    {
        $newArmyList = new ArmyList();
        $newArmyList->setName($data['name']);
        if (isset($data['description'])) {
            $newArmyList->setDescription($data['description']);
        }
        $newArmyList->setCreatedBy($user);
        $newArmyList->setArmy($data['army']);
        $listUnits = [];
        foreach ($data['units'] as $unitQuantity) {
            $unitId = $unitQuantity['unitId'];
            $quantity = $unitQuantity['quantity'];
            $unit = $this->unitRepository->find($unitId);
            for ($i = 0; $i < $quantity; $i++) {
                $newUnitList = new UnitList();
                $newUnitList->setList($newArmyList);
                $newUnitList->setUnit($unit);
                $listUnits[] = $newUnitList;
            }
        }
        foreach ($listUnits as $unitList) {
            $this->unitListRepository->save($unitList, true);
            $newArmyList->addUnitList($unitList);
        }

        $this->save($newArmyList, true);
        return $newArmyList;
    }

    public function save(ArmyList $entity, bool $flush = false): void
    {
        $this->getEntityManager()->persist($entity);
        if ($flush) {
            $this->getEntityManager()->flush();
        }
    }
}
