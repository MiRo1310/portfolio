<?php

namespace App\Entity;

use App\Shop\Account\Enum\UserRole;
use App\Shop\Account\Repository\UserRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

#[UniqueEntity(fields: ['email'])]
#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: UserRepository::class)]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    use Timestampable;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 180, unique: true)]
    private string $email;

    #[ORM\Column]
    private string $hashedPassword;

    #[ORM\Column(type: 'json')]
    private array $roles = [UserRole::Customer->value];

    #[ORM\OneToMany(targetEntity: Address::class, mappedBy: 'user', cascade: ['persist'])]
    private Collection $addresses;

    #[ORM\Column(type: 'boolean')]
    private bool $newsletterSubscribed = false;

    #[ORM\Column()]
    private \DateTimeImmutable $privacyPolicyAcceptedAt;

    public function __construct(string $email)
    {
        $this->email = $email;
        $this->addresses = new ArrayCollection();
        $this->privacyPolicyAcceptedAt = new \DateTimeImmutable();
    }

    public function getPrivacyPolicyAcceptedAt(): \DateTimeImmutable
    {
        return $this->privacyPolicyAcceptedAt;
    }

    public function getNewsletterSubscribed(): bool
    {
        return $this->newsletterSubscribed;
    }

    /**
     * @param bool $newsletterSubscribed
     */
    public function setNewsletterSubscribed(bool $newsletterSubscribed): void
    {
        $this->newsletterSubscribed = $newsletterSubscribed;
    }

    /**
     * @return Collection
     */
    public function getAddresses(): Collection
    {
        return $this->addresses;
    }

    /**
     * @param Collection $addresses
     */
    public function setAddresses(Collection $addresses): void
    {
        $this->addresses = $addresses;
    }

    /**
     * @param Address $address
     */
    public function addAddress(Address $address): void
    {
        if (!$this->addresses->contains($address)) {
            $this->addresses->add($address);
            $address->setUser($this);
        }
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    public function getHashedPassword(): ?string
    {
        return $this->hashedPassword;
    }

    /**
     * @param string $hashedPassword
     */
    public function setHashedPassword(string $hashedPassword): void
    {
        $this->hashedPassword = $hashedPassword;
    }

    public function getPassword(): string
    {
        return $this->hashedPassword;
    }

    public function getRoles(): array
    {
        return array_unique([...$this->roles, UserRole::Customer->value]);
    }

    /**
     * @param array $roles
     */
    public function setRoles(array $roles): void
    {
        $this->roles = $roles;
    }

    public function getUserIdentifier(): string
    {
        return $this->email;
    }

    /**
     * @return string
     */
    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * @param string $email
     */
    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    /**
     * @return UserRole[] array
     */
    public function getUserRoles(): array
    {
        return array_map(fn(string $role) => UserRole::tryFrom($role), $this->roles);
    }

    public function hasRole(UserRole $role): bool
    {
        return in_array($role->value, $this->roles, true);
    }
}
