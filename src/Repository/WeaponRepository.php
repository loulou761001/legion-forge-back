<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Weapon;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Symfony\Component\Serializer\SerializerInterface;

/**
 * @extends ServiceEntityRepository<Weapon>
 */
class WeaponRepository extends ServiceEntityRepository
{
    private $serializer;
    public function __construct(ManagerRegistry $registry, SerializerInterface $serializer)
    {
        parent::__construct($registry, Weapon::class);
        $this->serializer = $serializer;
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
