<?php

namespace App\Entity;

use App\Shop\Account\Enum\Country;
use App\Shop\Account\Enum\Gender;
use App\Shop\Account\Repository\AddressRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: AddressRepository::class)]
class Address
{
    use Timestampable;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class, inversedBy: 'addresses')]
    private ?User $user = null;

    #[ORM\Column(type: 'string', nullable: true, enumType: Gender::class)]
    private ?Gender $gender = Gender::Other;


    #[ORM\Column(type: 'string', length: 255)]
    private string $prename;


    #[ORM\Column(type: 'string', length: 255)]
    private string $name;


    #[ORM\Column(type: 'string', length: 255)]
    private string $street;

    #[ORM\Column(type: 'string', length: 10)]
    private string $houseNumber;

    #[ORM\Column(type: 'string', length: 10, nullable: true)]
    private ?string $addressAddition = null;

    #[ORM\Column(type: 'string', length: 255)]
    private string $city;

    #[ORM\Column(type: 'string', length: 255)]
    private string $postalCode;

    #[ORM\Column(type: 'enum', enumType: Country::class)]
    private Country $country;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $defaultAddress = false;

    #[ORM\Column(type: 'boolean', options: ['default' => false])]
    private bool $defaultBillingAddress = false;


    /**
     * @return bool
     */
    public function isDefaultBillingAddress(): bool
    {
        return $this->defaultBillingAddress;
    }

    /**
     * @param bool $defaultBillingAddress
     */
    public function setDefaultBillingAddress(bool $defaultBillingAddress): void
    {
        $this->defaultBillingAddress = $defaultBillingAddress;
    }

    /**
     * @param bool $defaultAddress
     */
    public function setDefaultAddress(bool $defaultAddress): void
    {
        $this->defaultAddress = $defaultAddress;
    }

    public function isDefaultAddress(): bool
    {
        return $this->defaultAddress;
    }

    /**
     * @return User|null
     */
    public function getUser(): ?User
    {
        return $this->user;
    }

    /**
     * @param User|null $user
     */
    public function setUser(?User $user): void
    {
        $this->user = $user;
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }

    /**
     * @param string $name
     */
    public function setName(string $name): void
    {
        $this->name = $name;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    /**
     * @return string|null
     */
    public function getAddressAddition(): ?string
    {
        return $this->addressAddition;
    }

    /**
     * @param string|null $addressAddition
     */
    public function setAddressAddition(?string $addressAddition): void
    {
        $this->addressAddition = $addressAddition;
    }

    /**
     * @return string
     */
    public function getCity(): string
    {
        return $this->city;
    }

    /**
     * @param string $city
     */
    public function setCity(string $city): void
    {
        $this->city = $city;
    }

    /**
     * @return Country
     */
    public function getCountry(): Country
    {
        return $this->country;
    }

    /**
     * @param Country $country
     */
    public function setCountry(Country $country): void
    {
        $this->country = $country;
    }

    /**
     * @return Gender|null
     */
    public function getGender(): ?Gender
    {
        return $this->gender;
    }

    /**
     * @param Gender|null $gender
     */
    public function setGender(?Gender $gender): void
    {
        $this->gender = $gender ?? Gender::Other;
    }

    /**
     * @return string
     */
    public function getHouseNumber(): string
    {
        return $this->houseNumber;
    }

    /**
     * @param string $houseNumber
     */
    public function setHouseNumber(string $houseNumber): void
    {
        $this->houseNumber = $houseNumber;
    }

    /**
     * @return string
     */
    public function getPostalCode(): string
    {
        return $this->postalCode;
    }

    /**
     * @param string $postalCode
     */
    public function setPostalCode(string $postalCode): void
    {
        $this->postalCode = $postalCode;
    }

    /**
     * @return string
     */
    public function getPrename(): string
    {
        return $this->prename;
    }

    /**
     * @param string $prename
     */
    public function setPrename(string $prename): void
    {
        $this->prename = $prename;
    }

    /**
     * @return string
     */
    public function getStreet(): string
    {
        return $this->street;
    }

    /**
     * @param string $street
     */
    public function setStreet(string $street): void
    {
        $this->street = $street;
    }


}
