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
  private ?string $name = null;

  #[ORM\Column(length: 255, unique: true, nullable: true)]
  #[Groups(['base_info'])]
  private ?string $slug = null;

  #[ORM\Column(type: Types::TEXT)]
  #[Assert\Length(min: 24, max: 4000)]
  #[Groups(['base_info'])]
  private ?string $description = null;

  #[ORM\Column(length: 255, nullable: true)]
  #[Assert\Length(min: 6, max: 36)]
  #[Groups(['base_info'])]
  private ?string $shortDescription = null;

  /**
   * @var Collection<int, Tag>
   */
  #[ORM\ManyToMany(targetEntity: Tag::class, inversedBy: 'tags')]
  #[Assert\Count(
    max: 20,
  )]
  private Collection $tags;

  /**
   * @var Collection<int, Army>
   */
  #[ORM\OneToMany(targetEntity: Army::class, mappedBy: 'gameSystem')]
  private Collection $armies;

  public function __construct()
  {
    $this->tags = new ArrayCollection();
    $this->armies = new ArrayCollection();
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
}
