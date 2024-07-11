<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Delete;
use ApiPlatform\Metadata\Get;
use ApiPlatform\Metadata\Post;
use ApiPlatform\Metadata\Put;
use ApiPlatform\Serializer\Filter\GroupFilter;
use App\Repository\ArmyRepository;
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

#[ORM\Entity(repositoryClass: ArmyRepository::class)]
#[ApiResource]
#[Put(security: "is_granted('ROLE_ADMIN') or (is_granted('ROLE_ARMY_CREATOR') and object.createdBy == user)")]
#[Post(security: "is_granted('ROLE_ADMIN') or is_granted('ROLE_ARMY_CREATOR')")]
#[Delete(security: "is_granted('ROLE_ADMIN') or object.createdBy == user", securityMessage: 'Sorry, but you are not the army owner.')]
#[Get(security: "is_granted('ROLE_ACTIVE')", securityMessage: 'Sorry, but you are not an active user.')]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity('name')]
#[UniqueEntity('slug')]
#[ApiFilter(SearchFilter::class, properties: ['slug' => 'exact'])]
#[ApiFilter(GroupFilter::class, arguments: ['parameterName' => 'groups', 'overrideDefaultGroups' => false])]
class Army
{
  #[ORM\ManyToOne(inversedBy: 'armies')]
  #[ORM\JoinColumn(nullable: false)]
  #[Groups(['explore_info', 'details_info'])]
  public ?User $createdBy = null;
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  #[Groups(['explore_info', 'details_info', 'game_armies_info', 'list_base_info'])]
  private ?int $id = null;

  #[ORM\Column(length: 255)]
  #[Groups(['explore_info', 'details_info', 'game_armies_info', 'list_base_info'])]
  private ?string $name = null;

  #[ORM\Column(length: 255, unique: true, nullable: true)]
  #[Groups(['explore_info', 'game_armies_info', 'details_info'])]
  private ?string $slug = null;

  #[ORM\Column(type: Types::TEXT)]
  #[Assert\Length(min: 12, max: 4000)]
  #[Assert\NotBlank]
  #[Groups(['explore_info', 'details_info'])]
  private ?string $description = null;

  #[ORM\Column(length: 128, nullable: true)]
  #[Assert\Length(min: 6, max: 128)]
  #[Groups(['explore_info', 'details_info', 'game_armies_info'])]
  private ?string $shortDescription = null;

  /**
   * @var Collection<int, Tag>
   */
  #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'armies')]
  #[Assert\Count(
    max: 20,
  )]
  #[Groups(['explore_info', 'details_info'])]
  private Collection $tags;

  #[ORM\ManyToOne(inversedBy: 'armies')]
  #[ORM\JoinColumn(nullable: false)]
  #[Groups(['explore_info', 'details_info', 'list_base_info'])]
  private ?GameSystem $gameSystem = null;

  /**
   * @var Collection<int, Unit>
   */
  #[ORM\OneToMany(targetEntity: Unit::class, mappedBy: 'army')]
  #[Groups(['details_info', 'game_armies_info'])]
  private Collection $units;
  #[Groups(['explore_info', 'game_armies_info'])]
  private int $unitCount;

  public function __construct()
  {
    $this->tags = new ArrayCollection();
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

  public function setCreatedBy(?User $createdBy): static
  {
    $this->createdBy = $createdBy;
    return $this;
  }

  public function getSlug(): ?string
  {
    return $this->slug;
  }

  public function setSlug(?string $slug): static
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
    $slug = $slugger->slug($name)->toString();
    $this->setSlug($slug);
  }

  public function getName(): ?string
  {
    return $this->name;
  }

  public function setName(string $name): static
  {
    $this->name = $name;
    $slugger = new AsciiSlugger();
    $slug = $slugger->slug($name)->toString();
    $this->setSlug($slug);
    return $this;
  }

  #[ORM\PreUpdate]
  public function setSlugOnUpdate(PreUpdateEventArgs $args): void
  {
    if ($args->hasChangedField('name')) {
      $name = $args->getNewValue('name');
      $slugger = new AsciiSlugger();
      $slug = $slugger->slug($name)->toString();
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
    if (isset($this->shortDescription) && strlen($this->shortDescription) > 0) {
      return $this->shortDescription;
    }
    if (!isset($this->description)) {
      return "";
    }
    return strlen($this->description) > 128
      ? substr($this->description, 0, 125) . '...'
      : $this->description;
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

  public function getGameSystem(): ?GameSystem
  {
    return $this->gameSystem;
  }

  public function setGameSystem(?GameSystem $gameSystem): static
  {
    $this->gameSystem = $gameSystem;
    return $this;
  }

  /**
   * @return Collection<int, Unit>
   */
  public function getUnits(): Collection
  {
    return $this->units;
  }

  public function getUnitCount(): int
  {
    return count($this->units);
  }

  public function addUnit(Unit $unit): static
  {
    if (!$this->units->contains($unit)) {
      $this->units->add($unit);
      $unit->setArmy($this);
    }

    return $this;
  }

  public function removeUnit(Unit $unit): static
  {
    if ($this->units->removeElement($unit)) {
      // set the owning side to null (unless already changed)
      if ($unit->getArmy() === $this) {
        $unit->setArmy(null);
      }
    }

    return $this;
  }
}
