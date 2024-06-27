<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\ArmyRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: ArmyRepository::class)]
#[ApiResource]
#[ORM\HasLifecycleCallbacks]
#[UniqueEntity('name')]
#[UniqueEntity('slug')]
class Army
{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  private ?int $id = null;

  #[ORM\ManyToOne(inversedBy: 'armies')]
  #[ORM\JoinColumn(nullable: false)]
  private ?User $createdBy = null;

  #[ORM\Column(length: 255)]
  private ?string $name = null;

  #[ORM\Column(length: 255, unique: true, nullable: true)]
  private ?string $slug = null;

  #[ORM\Column(type: Types::TEXT)]
  #[Assert\Length(min: 24, max: 4000)]
  private ?string $description = null;

  #[ORM\Column(length: 255, nullable: true)]
  private ?string $shortDescription = null;

  /**
   * @var Collection<int, Tag>
   */
  #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'armies')]
  #[Assert\Count(
    max: 20,
  )]
  private Collection $tags;

  #[ORM\ManyToOne(inversedBy: 'armies')]
  #[ORM\JoinColumn(nullable: false)]
  private ?GameSystem $gameSystem = null;

  public function __construct()
  {
    $this->tags = new ArrayCollection();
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

  public function getGameSystem(): ?GameSystem
  {
      return $this->gameSystem;
  }

  public function setGameSystem(?GameSystem $gameSystem): static
  {
      $this->gameSystem = $gameSystem;

      return $this;
  }
}
