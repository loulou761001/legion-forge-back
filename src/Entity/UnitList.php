<?php

namespace App\Entity;

use App\Repository\UnitListRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: UnitListRepository::class)]
class UnitList
{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  private ?int $id = null;

  #[ORM\ManyToOne(cascade: ['persist'])]
  #[ORM\JoinColumn(nullable: false)]
  private ?Unit $unit = null;

  #[ORM\ManyToOne(cascade: ['persist'])]
  #[ORM\JoinColumn(nullable: false)]
  private ?ArmyList $list = null;

  public function getId(): ?int
  {
    return $this->id;
  }

  public function getUnit(): ?Unit
  {
    return $this->unit;
  }

  public function setUnit(?Unit $unit): static
  {
    $this->unit = $unit;

    return $this;
  }

  public function getList(): ?ArmyList
  {
    return $this->list;
  }

  public function setList(?ArmyList $list): static
  {
    $this->list = $list;

    return $this;
  }
}
