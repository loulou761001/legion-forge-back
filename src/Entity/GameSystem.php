<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\GroupFilter;
use App\Repository\GameSystemRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: GameSystemRepository::class)]
#[ApiResource]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity('name')]
#[UniqueEntity('slug')]
#[ApiFilter(GroupFilter::class, arguments: ['parameterName' => 'groups', 'overrideDefaultGroups' => false])]
class GameSystem
{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  #[Groups(['base_info'])]
  private ?int $id = null;

  #[ORM\ManyToOne(inversedBy: 'tags')]
  #[ORM\JoinColumn(nullable: false)]
  private ?User $createdBy = null;

  #[ORM\Column(length: 255)]
  #[Groups(['base_info'])]
  #[Assert\Length(min: 6, max: 255)]
  #[Assert\NotBlank]
  private ?string $name = null;

  #[ORM\Column(length: 255, unique: true, nullable: true)]
  #[Groups(['base_info'])]
  #[Assert\Length(min: 6, max: 255)]
  private ?string $slug = null;

  #[ORM\Column(type: Types::TEXT)]
  #[Assert\Length(min: 24, max: 4000)]
  #[Assert\NotBlank]
  #[Groups(['base_info'])]
  private ?string $description = null;

  #[ORM\Column(length: 128, nullable: true)]
  #[Assert\Length(min: 6, max: 128)]
  #[Groups(['base_info'])]
  private ?string $shortDescription = null;

  /**
   * @var Collection<int, Tag>
   */
  #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'tags')]
  #[Assert\Count(
    min: 2,
    max: 20,
  )]
  private Collection $tags;

  /**
   * @var Collection<int, Army>
   */
  #[ORM\OneToMany(targetEntity: Army::class, mappedBy: 'gameSystem')]
  private Collection $armies;

  /**
   * @var Collection<int, SpecialRule>
   */
  #[ORM\OneToMany(targetEntity: SpecialRule::class, mappedBy: 'game', cascade: ["persist"], orphanRemoval: true)]
  #[Assert\Count(
    max: 64,
  )]
  private Collection $specialRules;

  /**
   * @var Collection<int, Stat>
   */
  #[Assert\Count(
    min: 1,
    max: 20,
  )]
  #[Assert\NotBlank()]
  #[ORM\OneToMany(targetEntity: Stat::class, mappedBy: 'game', cascade: ["persist"], orphanRemoval: true)]
  private Collection $stats;

  /**
   * @var Collection<int, Weapon>
   */
  #[ORM\OneToMany(targetEntity: Weapon::class, mappedBy: 'game', orphanRemoval: true)]
  #[Assert\Count(
    min: 1,
    max: 128,
  )]
  #[Assert\NotBlank()]
  private Collection $weapons;

  #[ORM\OneToOne(cascade: ['persist', 'remove'])]
  private ?MediaObjects $RulesPdf = null;

  /**
   * @var Collection<int, Faction>
   */
  #[ORM\OneToMany(targetEntity: Faction::class, mappedBy: 'game', orphanRemoval: true)]
  private Collection $factions;

  public function __construct()
  {
    $this->tags = new ArrayCollection();
    $this->armies = new ArrayCollection();
    $this->specialRules = new ArrayCollection();
    $this->stats = new ArrayCollection();
    $this->weapons = new ArrayCollection();
    $this->factions = new ArrayCollection();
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

  public function getSlug(): ?string
  {
    return $this->slug;
  }

  public function setSlug(string $slug): static
  {
    $this->slug = $slug;

    return $this;
  }

  #[ORM\PrePersist]
  public function setSlugOnPersist(PrePersistEventArgs $args): void
  {
    $object = $args->getObject();
    $name = $object->getName();
    $slugger = new AsciiSlugger();
    $slug = $slugger->slug($name);
    $this->setSlug($slug);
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

  #[ORM\PreUpdate]
  public function setSlugOnUpdate(PreUpdateEventArgs $args): void
  {
    if ($args->hasChangedField('name')) {
      $name = $args->getNewValue("name");
      $slugger = new AsciiSlugger();
      $slug = $slugger->slug($name);
      $this->setSlug($slug);
    }
  }

  public function getDescription(): ?string
  {
    return $this->description;
  }

  public function setDescription(string $description): static
  {
    $this->description = $description;

    return $this;
  }

  public function getShortDescription(): ?string
  {
    return $this->shortDescription;
  }

  public function setShortDescription(?string $shortDescription): static
  {
    $this->shortDescription = $shortDescription;

    return $this;
  }

  /**
   * @return Collection<int, Tag>
   */
  public function getTags(): Collection
  {
    return $this->tags;
  }

  public function addTag(Tag $tag): static
  {
    if (!$this->tags->contains($tag)) {
      $this->tags->add($tag);
    }

    return $this;
  }

  public function removeTag(Tag $tag): static
  {
    $this->tags->removeElement($tag);

    return $this;
  }

  /**
   * @return Collection<int, Army>
   */
  public function getArmies(): Collection
  {
    return $this->armies;
  }

  public function addArmy(Army $army): static
  {
    if (!$this->armies->contains($army)) {
      $this->armies->add($army);
      $army->setGameSystem($this);
    }

    return $this;
  }

  public function removeArmy(Army $army): static
  {
    if ($this->armies->removeElement($army)) {
      // set the owning side to null (unless already changed)
      if ($army->getGameSystem() === $this) {
        $army->setGameSystem(null);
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
    if (!$this->specialRules->contains($specialRule)) {
      $this->specialRules->add($specialRule);
      $specialRule->setGame($this);
    }

    return $this;
  }

  public function removeSpecialRule(SpecialRule $specialRule): static
  {
    if ($this->specialRules->removeElement($specialRule)) {
      // set the owning side to null (unless already changed)
      if ($specialRule->getGame() === $this) {
        $specialRule->setGame(null);
      }
    }

    return $this;
  }

  /**
   * @return Collection<int, Stat>
   */
  public function getStats(): Collection
  {
    return $this->stats;
  }

  public function addStat(Stat $stat): static
  {
    if (!$this->stats->contains($stat)) {
      $this->stats->add($stat);
      $stat->setGame($this);
    }

    return $this;
  }

  public function removeStat(Stat $stat): static
  {
    if ($this->stats->removeElement($stat)) {
      // set the owning side to null (unless already changed)
      if ($stat->getGame() === $this) {
        $stat->setGame(null);
      }
    }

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
    if (!$this->weapons->contains($weapon)) {
      $this->weapons->add($weapon);
      $weapon->setGame($this);
    }

    return $this;
  }

  public function removeWeapon(Weapon $weapon): static
  {
    if ($this->weapons->removeElement($weapon)) {
      // set the owning side to null (unless already changed)
      if ($weapon->getGame() === $this) {
        $weapon->setGame(null);
      }
    }

    return $this;
  }

  public function getRulesPdf(): ?MediaObjects
  {
    return $this->RulesPdf;
  }

  public function setRulesPdf(?MediaObjects $RulesPdf): static
  {
    $this->RulesPdf = $RulesPdf;

    return $this;
  }

  /**
   * @return Collection<int, Faction>
   */
  public function getFactions(): Collection
  {
      return $this->factions;
  }

  public function addFaction(Faction $faction): static
  {
      if (!$this->factions->contains($faction)) {
          $this->factions->add($faction);
          $faction->setGame($this);
      }

      return $this;
  }

  public function removeFaction(Faction $faction): static
  {
      if ($this->factions->removeElement($faction)) {
          // set the owning side to null (unless already changed)
          if ($faction->getGame() === $this) {
              $faction->setGame(null);
          }
      }

      return $this;
  }
}
