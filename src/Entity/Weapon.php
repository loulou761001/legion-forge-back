<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\WeaponRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: WeaponRepository::class)]
#[ApiResource]
class Weapon
{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  private ?int $id = null;

  #[ORM\ManyToOne]
  #[ORM\JoinColumn(nullable: false)]
  private ?User $createdBy = null;

  #[ORM\ManyToOne(inversedBy: 'weapons')]
  #[ORM\JoinColumn(nullable: false)]
  private ?GameSystem $game = null;

  #[ORM\Column(length: 64)]
  #[Assert\Length(min: 6, max: 64)]
  #[Assert\NotBlank]
  private ?string $name = null;

  #[ORM\Column(length: 255, nullable: true)]
  #[Assert\Length(min: 6, max: 255)]
  private ?string $description = null;

  /**
   * @var Collection<int, WeaponStat>
   */
  #[ORM\OneToMany(targetEntity: WeaponStat::class, mappedBy: 'weapon', orphanRemoval: true)]
  #[Assert\Count(max: 20)]
  private Collection $weaponStats;

  /**
   * @var Collection<int, SpecialRule>
   */
  #[ORM\ManyToMany(targetEntity: SpecialRule::class, inversedBy: 'weapons')]
  private Collection $rules;

  public function __construct()
  {
    $this->weaponStats = new ArrayCollection();
    $this->rules = new ArrayCollection();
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
   * @return Collection<int, WeaponStat>
   */
  public function getWeaponStats(): Collection
  {
    return $this->weaponStats;
  }

  public function getStats(): Collection
  {
    $weaponStats = $this->weaponStats;
    $stats = array_map(function ($ws) {
      $stat = $ws->getStat();
      $stat->setValue($ws->getValue());
      return $stat;
    }, $weaponStats->toArray());
    return new ArrayCollection($stats);
  }

  public function addWeaponStat(WeaponStat $weaponStat): static
  {
    if (!$this->weaponStats->contains($weaponStat)) {
      $this->weaponStats->add($weaponStat);
      $weaponStat->setWeapon($this);
    }

    return $this;
  }

  public function removeWeaponStat(WeaponStat $weaponStat): static
  {
    if ($this->weaponStats->removeElement($weaponStat)) {
      // set the owning side to null (unless already changed)
      if ($weaponStat->getWeapon() === $this) {
        $weaponStat->setWeapon(null);
      }
    }

    return $this;
  }

  /**
   * @return Collection<int, SpecialRule>
   */
  public function getRules(): Collection
  {
    return $this->rules;
  }

  public function addRule(SpecialRule $rule): static
  {
    if (!$this->rules->contains($rule)) {
      $this->rules->add($rule);
    }

    return $this;
  }

  public function removeRule(SpecialRule $rule): static
  {
    $this->rules->removeElement($rule);

    return $this;
  }
}
