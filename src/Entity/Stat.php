<?php

declare(strict_types=1);

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use App\Repository\StatRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: StatRepository::class)]
#[ApiResource]
class Stat
{
    #[Groups(['base_info', 'details_info'])]
    public ?int $value = null;
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['base_info', 'details_info'])]
    private ?int $id = null;
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $createdBy = null;
    #[ORM\ManyToOne(cascade: ['persist'], inversedBy: 'stats')]
    #[ORM\JoinColumn(nullable: false)]
    private ?GameSystem $game = null;
    #[ORM\Column(length: 64)]
    #[Assert\Length(min: 4, max: 64)]
    #[Assert\NotBlank]
    #[Groups(['base_info', 'details_info'])]
    private ?string $name = null;
    #[ORM\Column(length: 6)]
    #[Assert\Length(min: 1, max: 6)]
    #[Assert\NotBlank]
    #[Groups(['base_info', 'details_info'])]
    private ?string $shortName = null;
    #[ORM\Column(length: 6)]
    #[Groups(['details_info'])]
    #[Assert\Choice(['weapon', 'unit'])]
    private ?string $type = null;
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

    public function getShortName(): ?string
    {
        return $this->shortName;
    }

    public function setShortName(string $shortName): static
    {
        $this->shortName = $shortName;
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

    public function getValue(): ?int
    {
        return $this->value;
    }

    public function setValue(int $value): static
    {
        $this->value = $value;
        return $this;
    }
}
