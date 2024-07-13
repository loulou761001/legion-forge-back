<?php

namespace App\Entity;

use ApiPlatform\Metadata\ApiResource;
use ApiPlatform\Metadata\Get;
use App\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Event\PrePersistEventArgs;
use Doctrine\ORM\Event\PreUpdateEventArgs;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\String\Slugger\AsciiSlugger;
use Symfony\Component\Validator\Constraints as Assert;

#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ORM\Table(name: '`user`')]
#[UniqueEntity('email')]
#[UniqueEntity('username')]
#[UniqueEntity('slug')]
#[ApiResource]
#[Get(security: "is_granted('ROLE_ACTIVE')", securityMessage: 'Sorry, but you are not an active user.')]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
  #[ORM\Id]
  #[ORM\GeneratedValue]
  #[ORM\Column]
  #[Groups(['user_admin', 'user_public', 'user_no_pass'])]
  private ?int $id = null;

  #[ORM\Column(length: 180, unique: true)]
  #[Assert\NotBlank]
  #[Assert\Length(min: 6, max: 36)]
  #[Groups(['user_no_pass', 'user_admin', 'user_public'])]
  private ?string $username = null;

  /**
   * @var list<string> The user roles
   */
  #[ORM\Column]
  #[Groups(['user_no_pass', 'user_admin', 'user_public'])]
  private array $roles = ['ROLE_USER'];

  /**
   * @var string The hashed password
   */
  #[ORM\Column(nullable: true)]
  private ?string $password = null;

  #[ORM\Column(length: 180, unique: true, nullable: true)]
  #[Groups(['user_no_pass', 'user_admin', 'user_public'])]
  private ?string $slug = null;

  #[ORM\Column(length: 255, nullable: true)]
  #[Groups(['user_admin'])]
  private ?string $token = null;

  #[ORM\Column(type: Types::DATETIME_MUTABLE, nullable: true)]
  #[Groups(['user_admin'])]
  private ?\DateTimeInterface $tokenTime = null;

  #[ORM\Column(length: 255, unique: true)]
  #[Assert\NotBlank]
  #[Assert\Email]
  #[Groups(['user_no_pass', 'user_admin'])]
  private ?string $email = null;

  #[ORM\Column]
  #[Groups(['user_no_pass', 'user_admin'])]
  private ?\DateTimeImmutable $createdAt = null;

  private array $validRoles = ["ROLE_USER", "ROLE_BANNED", "ROLE_ACTIVE", "ROLE_ARMY_CREATOR", "ROLE_GAME_CREATOR", "ROLE_ADMIN"];

  /**
   * @var Collection<int, GameSystem>
   */
  #[ORM\OneToMany(targetEntity: GameSystem::class, mappedBy: 'createdBy', orphanRemoval: true)]
  private Collection $gameSystems;
  /**
   * @var Collection<int, Army>
   */
  #[ORM\OneToMany(targetEntity: Army::class, mappedBy: 'createdBy', orphanRemoval: true)]
  private Collection $armies;

  /**
   * @var Collection<int, ArmyList>
   */
  #[ORM\OneToMany(targetEntity: ArmyList::class, mappedBy: 'createdBy', orphanRemoval: true)]
  private Collection $armyLists;

  public function __construct()
  {
    $this->gameSystems = new ArrayCollection();
    $this->armies = new ArrayCollection();
    $this->armyLists = new ArrayCollection();
  }

  public function getId(): ?int
  {
    return $this->id;
  }

  /**
   * A visual identifier that represents this user.
   *
   * @see UserInterface
   */
  public function getUserIdentifier(): string
  {
    return (string)$this->username;
  }

  public function addRole(string $role): static
  {
    if (!in_array($role, $this->validRoles) || in_array($role, $this->getRoles())) {
      return $this;
    }
    $newRoles = [...$this->roles];
    $newRoles[] = $role;
    $this->roles = $newRoles;
    return $this;
  }

  /**
   * @return list<string>
   * @see UserInterface
   *
   */
  public function getRoles(): array
  {
    $roles = $this->roles;
    // guarantee every user at least has ROLE_USER
    $roles[] = 'ROLE_USER';

    return array_unique($roles);
  }

  /**
   * @param list<string> $roles
   */
  public function setRoles(array $roles): static
  {
    $this->roles = $roles;

    return $this;
  }

  public function removeRole(string $role): static
  {
    if (!in_array($role, $this->validRoles) || !in_array($role, $this->getRoles())) {
      return $this;
    }
    $newRoles = [...$this->roles];
    array_filter(
      $newRoles,
      function ($item) use ($role) {
        return $item !== $role;
      }
    );
    $this->roles = $newRoles;
    return $this;
  }

  /**
   * @see PasswordAuthenticatedUserInterface
   */
  public function getPassword(): string
  {
    return $this->password;
  }

  public function setPassword(string $password): static
  {
    $this->password = $password;

    return $this;
  }

  /**
   * @see UserInterface
   */
  public function eraseCredentials(): void
  {
    // If you store any temporary, sensitive data on the user, clear it here
    // $this->plainPassword = null;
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

  public function generateToken(
    string $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',
    int    $length = 24,
    bool   $includeMicrotime = true
  ): void
  {
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
      $randomString .= $characters[random_int(0, $charactersLength - 1)];
    }
    if ($includeMicrotime) {
      $this->setToken($randomString . str_replace('.', '', microtime(true)));
    } else {
      $this->setToken($randomString);
    }

    $this->setTokenTime(new \DateTime('now'));
  }

  public function checkTokenValidity(): bool
  {
    if ($this->getToken() === null || $this->getTokenTime() === null) {
      return false;
    }
    $currentTime = new \DateTime("now");

    $laterTime = $this->getTokenTime()->modify('+15 minutes');
    if ($laterTime > $currentTime) {
      return true;
    }
    return false;
  }

  public function getToken(): ?string
  {
    return $this->token;
  }

  public function setToken(?string $token): static
  {
    $this->token = $token;

    return $this;
  }

  public function getTokenTime(): ?\DateTimeInterface
  {
    return $this->tokenTime;
  }

  public function setTokenTime(?\DateTimeInterface $tokenTime): static
  {
    $this->tokenTime = $tokenTime;

    return $this;
  }

  public function getEmail(): ?string
  {
    return $this->email;
  }

  public function setEmail(string $email): static
  {
    $this->email = trim($email);

    return $this;
  }

  public function getCreatedAt(): ?\DateTimeImmutable
  {
    return $this->createdAt;
  }

  public function setCreatedAt(\DateTimeImmutable $createdAt): static
  {
    $this->createdAt = $createdAt;

    return $this;
  }

  public function getIsValid()
  {
    return (isset($this->password) && in_array("ROLE_ACTIVE", $this->roles) && !in_array("ROLE_BANNED", $this->roles));
  }

  #[ORM\PrePersist]
  public function setCreatedAtOnPersist(): void
  {
    $this->setCreatedAt(new \DateTimeImmutable('now'));
  }

  #[ORM\PrePersist]
  public function setSlugOnPersist(PrePersistEventArgs $args): void
  {
    $object = $args->getObject();
    $username = $object->getUsername();
    $slugger = new AsciiSlugger();
    $slug = $slugger->slug($username);
    $this->setSlug($slug);
  }

//  PERSIST AND UPDATE FUNCTIONS

  public function getUsername(): ?string
  {
    return $this->username;
  }

  public function setUsername(string $username): static
  {
    $this->username = trim($username);

    $slugger = new AsciiSlugger();
    $slug = $slugger->slug(trim($username));
    $this->setSlug($slug);

    return $this;
  }

  #[ORM\PreUpdate]
  public function setSlugOnUpdate(PreUpdateEventArgs $args): void
  {
    if ($args->hasChangedField('username')) {
      $username = $args->getNewValue("username");
      $slugger = new AsciiSlugger();
      $slug = $slugger->slug($username);
      $this->setSlug($slug);
    }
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
    if (!$this->gameSystems->contains($gameSystem)) {
      $this->gameSystems->add($gameSystem);
      $gameSystem->setCreatedBy($this);
    }

    return $this;
  }

  public function removeGameSystem(GameSystem $gameSystem): static
  {
    if ($this->gameSystems->removeElement($gameSystem)) {
      // set the owning side to null (unless already changed)
      if ($gameSystem->getCreatedBy() === $this) {
        $gameSystem->setCreatedBy(null);
      }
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
    if (!$this->armies->contains($army)) {
      $this->armies->add($army);
      $army->setCreatedBy($this);
    }

    return $this;
  }

  public function removeArmy(Army $army): static
  {
    if ($this->armies->removeElement($army)) {
      // set the owning side to null (unless already changed)
      if ($army->getCreatedBy() === $this) {
        $army->setCreatedBy(null);
      }
    }

    return $this;
  }

  /**
   * @return Collection<int, ArmyList>
   */
  public function getArmyLists(): Collection
  {
    return $this->armyLists;
  }

  public function addArmyList(ArmyList $armyList): static
  {
    if (!$this->armyLists->contains($armyList)) {
      $this->armyLists->add($armyList);
      $armyList->setCreatedBy($this);
    }

    return $this;
  }

  public function removeArmyList(ArmyList $armyList): static
  {
    if ($this->armyLists->removeElement($armyList)) {
      // set the owning side to null (unless already changed)
      if ($armyList->getCreatedBy() === $this) {
        $armyList->setCreatedBy(null);
      }
    }

    return $this;
  }

}
