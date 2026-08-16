<?php

namespace App\Entity;

use App\Entity\ValueObject\Money;
use App\Exception\InvalidMinMaxPurchaseException;
use App\Exception\InvalidMinPurchaseException;
use App\Shop\Product\Repository\ProductRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: ProductRepository::class)]
class Product
{
    use Timestampable;

    public const MAX_PURCHASE = 50;
    public const MIN_PURCHASE = 1;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private string $name;

    #[ORM\Column(length: 255)]
    private string $slug;

    #[ORM\Embedded(class: Money::class)]
    private Money $price;

    #[ORM\Column(type: 'integer')]
    private int $stock = 0;

    #[ORM\Column(type: 'integer')]
    private int $minPurchase;

    #[ORM\Column(type: 'integer')]
    private int $maxPurchase;

    #[ORM\ManyToMany(targetEntity: Category::class, inversedBy: 'products')]
    private Collection $categories;

    public function __construct(
        string $name,
        string $slug,
        Money  $price,
        ?int   $minPurchase = self::MIN_PURCHASE,
        ?int   $maxPurchase = self::MAX_PURCHASE)
    {
        $this->name = $name;
        $this->slug = $slug;
        $this->price = $price;
        $this->categories = new ArrayCollection();

        $this->validateMinMaxPurchase($minPurchase, $maxPurchase);
        $this->minPurchase = $minPurchase;
        $this->maxPurchase = $maxPurchase;
    }

    public function getCreatedAt(): ?\DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getUpdatedAt(): ?\DateTimeImmutable
    {
        return $this->updatedAt;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Collection
     */
    public function getCategories(): Collection
    {
        return $this->categories;
    }

    /**
     * @param Category $category
     */
    public function addCategory(Category $category): void
    {
        if (!$this->categories->contains($category)) {
            $this->categories->add($category);
        }
    }

    public function removeCategory(Category $category): void
    {
        $this->categories->removeElement($category);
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

    /**
     * @return Money
     */
    public function getPrice(): Money
    {
        return $this->price;
    }

    /**
     * @param Money $price
     */
    public function setPrice(Money $price): void
    {
        $this->price = $price;
    }

    /**
     * @return string
     */
    public function getSlug(): string
    {
        return $this->slug;
    }

    /**
     * @param string $slug
     */
    public function setSlug(string $slug): void
    {
        $this->slug = $slug;
    }

    /**
     * @return int
     */
    public function getStock(): int
    {
        return $this->stock;
    }

    /**
     * @param int $stock
     */
    public function setStock(int $stock): void
    {
        $this->stock = $stock;
    }

    /**
     * @param int $minPurchase
     */
    public function setMinPurchase(int $minPurchase): void
    {
        $this->validateMinMaxPurchase($minPurchase, $this->getMaxPurchase());
        $this->minPurchase = $minPurchase;
    }

    /**
     * @return int
     */
    public function getMinPurchase(): int
    {
        return max($this->minPurchase, self::MIN_PURCHASE);
    }

    /**
     * @param int $maxPurchase
     */
    public function setMaxPurchase(int $maxPurchase): void
    {
        $this->validateMinMaxPurchase($this->getMinPurchase(), $maxPurchase);
        $this->maxPurchase = $maxPurchase;
    }

    /**
     * @return int
     */
    public function getMaxPurchase(): int
    {
        return min($this->maxPurchase, self::MAX_PURCHASE);
    }

    private function validateMinMaxPurchase(int $min, int $max): void
    {
        if ($min <= 0 || $max <= 0|| $min > $max) {
            throw new InvalidMinMaxPurchaseException($this, $min, $max);
        }

    }
}
