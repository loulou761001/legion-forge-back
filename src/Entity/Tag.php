<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Doctrine\Orm\Filter\SearchFilter;
use ApiPlatform\Metadata\ApiFilter;
use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Serializer\Filter\GroupFilter;
use App\Repository\TagRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: TagRepository::class)]
#[ApiResource]
#[UniqueEntity('name')]
#[ApiFilter(GroupFilter::class, arguments: ['parameterName' => 'groups', 'overrideDefaultGroups' => false])]
#[ApiFilter(SearchFilter::class, properties: ['type' => 'exact'])]
class Tag
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['base_info', 'details_info'])]
    private ?int $id = null;
    #[ORM\Column(length: 64)]
    #[Groups(['base_info', 'details_info'])]
    private ?string $name = null;
    #[ORM\Column(length: 4)]
    #[Assert\Choice(['game', 'army'])]
    #[Groups(['base_info', 'details_info'])]
    private ?string $type = null;
    /**
     * @var Collection<int, GameSystem>
     */
    #[ORM\ManyToMany(targetEntity: GameSystem::class, mappedBy: 'tags')]
    private Collection $gameSystems;
    /**
     * @var Collection<int, Army>
     */
    #[ORM\ManyToMany(targetEntity: Army::class, mappedBy: 'tags')]
    private Collection $armies;
    public function __construct()
    {
        $this->gameSystems = new ArrayCollection();
        $this->armies = new ArrayCollection();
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
     * @return Collection<int, GameSystem>
     */
    public function getGameSystems(): Collection
    {
        return $this->gameSystems;
    }

    public function addGameSystem(GameSystem $gameSystem): static
    {
        if (! $this->gameSystems->contains($gameSystem)) {
            $this->gameSystems->add($gameSystem);
            $gameSystem->addTag($this);
        }

        return $this;
    }

    public function removeGameSystem(GameSystem $gameSystem): static
    {
        if ($this->gameSystems->removeElement($gameSystem)) {
            $gameSystem->removeTag($this);
        }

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
        if (! $this->armies->contains($army)) {
            $this->armies->add($army);
            $army->addTag($this);
        }

        return $this;
    }

    public function removeArmy(Army $army): static
    {
        if ($this->armies->removeElement($army)) {
            $army->removeTag($this);
        }

        return $this;
    }
}
