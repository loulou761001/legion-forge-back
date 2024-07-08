<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\SpecialRuleRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: SpecialRuleRepository::class)]
#[ApiResource]
class SpecialRule
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['base_info', 'details_info'])]
    private ?int $id = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;
    #[ORM\ManyToOne(cascade: ['persist'], inversedBy: 'specialRules')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GameSystem $game = null;
    #[ORM\Column(length: 24)]
    #[Groups(['base_info', 'details_info'])]
    #[Assert\Length(min: 2, max: 24)]
    #[Assert\NotBlank]
    private ?string $name = null;
    #[ORM\Column(length: 255)]
    #[Groups(['base_info', 'details_info'])]
    #[Assert\Length(min: 12, max: 255)]
    #[Assert\NotBlank]
    private ?string $description = null;
    /**
     * @var Collection<int, Weapon>
     */
    #[ORM\ManyToMany(targetEntity: Weapon::class, mappedBy: 'rules')]
    private Collection $weapons;
    #[ORM\Column(length: 6)]
    #[Assert\Choice(['unit', 'weapon'])]
    #[Groups(['details_info', 'game_armies_info'])]
    private ?string $type = null;
    /**
     * @var Collection<int, Unit>
     */
    #[ORM\ManyToMany(targetEntity: Unit::class, mappedBy: 'specialRules')]
    private Collection $units;
    public function __construct()
    {
        $this->weapons = new ArrayCollection();
        $this->units = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedBy(): ?User
    {
        return $this->createdBy;
    }

    public function setCreatedBy(User $createdBy): static
    {
        $this->createdBy = $createdBy;
        return $this;
    }

    public function getGame(): ?GameSystem
    {
        return $this->game;
    }

    public function setGame(?GameSystem $game): static
    {
        $this->game = $game;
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

    /**
     * @return Collection<int, Weapon>
     */
    public function getWeapons(): Collection
    {
        return $this->weapons;
    }

    public function addWeapon(Weapon $weapon): static
    {
        if (! $this->weapons->contains($weapon)) {
            $this->weapons->add($weapon);
            $weapon->addRule($this);
        }

        return $this;
    }

    public function removeWeapon(Weapon $weapon): static
    {
        if ($this->weapons->removeElement($weapon)) {
            $weapon->removeRule($this);
        }

        return $this;
    }

    public function getType(): ?string
    {
        return $this->type;
    }

    public function setType(string $type): static
    {
        $this->type = $type;
        return $this;
    }

    /**
     * @return Collection<int, Unit>
     */
    public function getUnits(): Collection
    {
        return $this->units;
    }

    public function addUnit(Unit $unit): static
    {
        if (! $this->units->contains($unit)) {
            $this->units->add($unit);
            $unit->addSpecialRule($this);
        }

        return $this;
    }

    public function removeUnit(Unit $unit): static
    {
        if ($this->units->removeElement($unit)) {
            $unit->removeSpecialRule($this);
        }

        return $this;
    }
}
