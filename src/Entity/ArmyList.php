<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Serializer\Filter\GroupFilter;
use App\Repository\ArmyListRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ArmyListRepository::class)]
#[ApiResource(order: ['id' => 'DESC'])]
#[ApiFilter(GroupFilter::class, arguments: ['parameterName' => 'groups', 'overrideDefaultGroups' => false])]
#[Put(security: "is_granted('ROLE_ADMIN') or object.createdBy == user")]
#[Get(security: "is_granted('ROLE_ADMIN') or object.createdBy == user", securityMessage: 'Sorry, but you are not the list\'s owner.')]
#[Delete(security: "is_granted('ROLE_ADMIN') or object.createdBy == user", securityMessage: 'Sorry, but you are not the list\'s owner.')]
class ArmyList
{

  #[ORM\ManyToOne(inversedBy: 'armyLists')]
  #[ORM\JoinColumn(nullable: false)]
  public ?User $createdBy = null;
  /**
   * @var Collection<int, UnitList>
   */
  #[ORM\OneToMany(targetEntity: UnitList::class, mappedBy: 'list', orphanRemoval: true)]
  #[Assert\Count(min: 1, max: 999)]
  private Collection $unitLists;
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  #[Groups(['list_base_info'])]
  private ?int $id = null;
  #[ORM\Column(length: 64)]
  #[Groups(['list_base_info'])]
  private ?string $name = null;
  #[ORM\Column(length: 255, nullable: true)]
  #[Groups(['list_base_info'])]
  private ?string $description = null;
  #[Groups(['list_details_info'])]
  private ?Collection $units = null;

  #[Groups(['list_base_info'])]
  private int $unitsCount = 0;

  #[ORM\ManyToOne]
  #[ORM\JoinColumn(nullable: false)]
  #[Groups(['list_base_info'])]
  private ?Army $army = null;

  public function __construct()
  {
    $this->units = new ArrayCollection();
    $this->unitLists = new ArrayCollection();
  }

  public function getId(): ?int
  {
    return $this->id;
  }

  public function getName(): ?string
  {
    return $this->name;
  }

  public function setName(string $name): static
  {
    $this->name = $name;

    return $this;
  }

  public function getDescription(): ?string
  {
    return $this->description;
  }

  public function setDescription(?string $description): static
  {
    $this->description = $description;

    return $this;
  }

  public function getCreatedBy(): ?User
  {
    return $this->createdBy;
  }

  public function setCreatedBy(?User $createdBy): static
  {
    $this->createdBy = $createdBy;

    return $this;
  }

  /**
   * @return Collection<int, UnitList>
   */
  public function getUnitLists(): Collection
  {
    return $this->unitLists;
  }

  public function getUnitsCount(): int
  {
    return count($this->getUnits());
  }

  public function getUnits(): Collection
  {
    $unitLists = $this->unitLists;
    $units = array_map(static function ($ul) {
      return $ul->getUnit();
    }, $unitLists->toArray());
    return new ArrayCollection($units);
  }

  public function addUnitList(UnitList $unitList): static
  {
    if (!$this->unitLists->contains($unitList)) {
      $this->unitLists->add($unitList);
      $unitList->setList($this);
    }

    return $this;
  }

  public function removeUnitList(UnitList $unitList): static
  {
    if ($this->unitLists->removeElement($unitList)) {
      // set the owning side to null (unless already changed)
      if ($unitList->getUnit() === $this) {
        $unitList->setList(null);
      }
    }

    return $this;
  }

  public function getArmy(): ?Army
  {
    return $this->army;
  }

  public function setArmy(?Army $army): static
  {
    $this->army = $army;

    return $this;
  }
}
