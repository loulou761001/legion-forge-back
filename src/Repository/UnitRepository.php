<?php

namespace App\Repository;

use App\Entity\Unit;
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

  public function __construct(ManagerRegistry $registry, SerializerInterface $serializer, WeaponRepository $weaponRepository)
  {
    parent::__construct($registry, Unit::class);
    $this->serializer = $serializer;
    $this->weaponRepository = $weaponRepository;
  }

  public function getUnitDetails(int $unitId)
  {
    $unitFound = $this->find($unitId);
    $unitObj = json_decode($this->serializer->serialize($unitFound, "json", ['groups' => 'details_info']));
    foreach ($unitFound->getWeapons() as $weaponIndex => $weapon) {
      $unitObj->weapons[$weaponIndex] = $this->weaponRepository->getWeaponDetails($weapon);
    }

    return $unitObj;
  }

  private function getIdNumberFromString(string $idString)
  {
    $idExploded = explode("/", $idString);
    return end($idExploded);
  }
}
