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
  private ?string $name = null;

  #[ORM\Column(length: 255, nullable: true)]
  #[Assert\Length(min: 6, max: 255)]
  private ?string $description = null;

  /**
   * @var Collection<int, WeaponStat>
   */
  #[ORM\OneToMany(targetEntity: WeaponStat::class, mappedBy: 'weapon', orphanRemoval: true)]
  #[Assert\Count(max: 20)]
  private Collection $stats;

  public function __construct()
  {
    $this->stats = new ArrayCollection();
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
  public function getStats(): Collection
  {
    return $this->stats;
  }

  public function addStat(WeaponStat $stat): static
  {
    if (!$this->stats->contains($stat)) {
      $this->stats->add($stat);
      $stat->setWeapon($this);
    }

    return $this;
  }

  public function removeStat(WeaponStat $stat): static
  {
    if ($this->stats->removeElement($stat)) {
      // set the owning side to null (unless already changed)
      if ($stat->getWeapon() === $this) {
        $stat->setWeapon(null);
      }
    }

    return $this;
  }
}
