<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use App\Repository\UnitRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UnitRepository::class)]
#[ApiResource]
#[Delete(security: "is_granted('ROLE_ADMIN') or object.createdBy == user", securityMessage: 'Sorry, but you are not the unit\'s owner.')]
class Unit
{
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    public ?User $createdBy = null;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['base_info', 'details_info', 'game_armies_info'])]
    private ?int $id = null;
    #[ORM\Column]
    #[Assert\Length(min: 1, max: 99)]
    #[Groups(['base_info', 'details_info', 'game_armies_info'])]
    private ?int $modelCount = null;
    #[ORM\Column(length: 64)]
    #[Assert\Length(min: 6, max: 64)]
    #[Assert\NotBlank]
    #[Groups(['base_info', 'details_info', 'game_armies_info'])]
    private ?string $name = null;
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    #[Assert\Length(min: 6, max: 400)]
    #[Groups(['base_info', 'details_info', 'game_armies_info'])]
    private ?string $description = null;
    #[ORM\ManyToOne(inversedBy: 'units')]
    private ?Army $army = null;
    #[ORM\Column]
    #[Groups(['details_info', 'game_armies_info'])]
    private bool $isHq = false;
    #[ORM\Column]
    #[Assert\Length(min: 1, max: 9999)]
    #[Groups(['details_info', 'game_armies_info'])]
    private ?int $pointsCost = null;
    /**
     * @var Collection<int, UnitWeapon>
     */
    #[ORM\OneToMany(targetEntity: UnitWeapon::class, mappedBy: 'unit', orphanRemoval: true)]
    #[Assert\Count(min: 0, max: 99)]
    private Collection $unitWeapons;
    #[Groups(['details_info', 'game_armies_info'])]
    private Collection $weapons;
    /**
     * @var Collection<int, SpecialRule>
     */
    #[ORM\ManyToMany(targetEntity: SpecialRule::class, inversedBy: 'units')]
    #[Assert\Count(min: 0, max: 20)]
    #[Groups(['details_info', 'game_armies_info'])]
    private Collection $specialRules;
    public function __construct()
    {
        $this->unitWeapons = new ArrayCollection();
        $this->specialRules = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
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

    public function getModelCount(): ?int
    {
        return $this->modelCount;
    }

    public function setModelCount(int $modelCount): static
    {
        $this->modelCount = $modelCount;
        return $this;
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

    public function getArmy(): ?Army
    {
        return $this->army;
    }

    public function setArmy(?Army $army): static
    {
        $this->army = $army;
        return $this;
    }

    public function isHq(): bool
    {
        return $this->isHq;
    }

    public function setHq(bool $isHq): static
    {
        $this->isHq = $isHq;
        return $this;
    }

    public function getPointsCost(): ?int
    {
        return $this->pointsCost;
    }

    public function setPointsCost(int $pointsCost): static
    {
        $this->pointsCost = $pointsCost;
        return $this;
    }

    /**
     * @return Collection<int, UnitWeapon>
     */
    public function getUnitWeapons(): Collection
    {
        return $this->unitWeapons;
    }

    public function getWeapons(): Collection
    {
        $unitWeapons = $this->unitWeapons;
        $weapons = array_map(static function ($uw) {
            return $uw->getWeapon();
        }, $unitWeapons->toArray());
        return new ArrayCollection($weapons);
    }

    public function addUnitWeapon(UnitWeapon $unitWeapon): static
    {
        if (! $this->unitWeapons->contains($unitWeapon)) {
            $this->unitWeapons->add($unitWeapon);
            $unitWeapon->setUnit($this);
        }

        return $this;
    }

    public function removeUnitWeapon(UnitWeapon $unitWeapon): static
    {
        if ($this->unitWeapons->removeElement($unitWeapon)) {
            // set the owning side to null (unless already changed)
            if ($unitWeapon->getUnit() === $this) {
                $unitWeapon->setUnit(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, SpecialRule>
     */
    public function getSpecialRules(): Collection
    {
        return $this->specialRules;
    }

    public function addSpecialRule(SpecialRule $specialRule): static
    {
        if (! $this->specialRules->contains($specialRule)) {
            $this->specialRules->add($specialRule);
        }

        return $this;
    }

    public function removeSpecialRule(SpecialRule $specialRule): static
    {
        $this->specialRules->removeElement($specialRule);
        return $this;
    }
}
