<?php

namespace App\Entity;

use App\Entity\ValueObject\Money;
use App\Exception\InvalidMaxPurchaseException;
use App\Exception\InvalidMinMaxPurchaseException;
use App\Exception\InvalidMinPurchaseException;
use App\Exception\InvalidQuantityException;
use App\Shop\Order\Repository\OrderRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: OrderRepository::class)]
class OrderItem
{

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: Order::class, inversedBy: 'orderItems')]
    private Order $order;

    #[ORM\Embedded(class: Money::class)]
    private Money $unitPrice;

    #[ORM\ManyToOne(targetEntity: Product::class)]
    private Product $product;

    #[ORM\Column(type: 'integer')]
    private int $quantity;

    public function __construct(
        Product $product,
        int     $quantity,
    )
    {
        $this->setProduct($product);
        $this->setQuantity($quantity);
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
    }

    /**
     * @return Order
     */
    public function getOrder(): Order
    {
        return $this->order;
    }

    /**
     * @param Order $order
     */
    public function setOrder(Order $order): void
    {
        if (isset($this->order)) {
            throw new \LogicException('OrderItem is already assigned to an Order');
        }
        $this->order = $order;
    }

    /**
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }

    /**
     * @param int $quantity
     */
    public function setQuantity(int $quantity): void
    {
        if ($quantity <= 0) {
            throw new InvalidQuantityException($this->product, $quantity);
        }

        $min = max($quantity, $this->getMinPurchase());
        $max = min($this->getMaxPurchase(), $min);

        if ($quantity < $min) {
            throw new InvalidMinPurchaseException($this->product, $this->getMinPurchase());
        }
        if ($quantity > $max) {
            throw new InvalidMaxPurchaseException($this->product, $this->getMaxPurchase());
        }

        if ($this->getMinPurchase() > $this->getMaxPurchase()) {
            throw new InvalidMinMaxPurchaseException($this->product, $this->getMinPurchase(), $this->getMaxPurchase());
        }

        $this->quantity = $quantity;
    }

    /**
     * @return int
     */
    public function getMaxPurchase(): int
    {
        return $this->getProduct()->getMaxPurchase();
    }

    /**
     * @return int
     */
    public function getMinPurchase(): int
    {
        return $this->getProduct()->getMinPurchase();
    }

    public function getLineTotal(): Money
    {
        return $this->getUnitPrice()->multiply($this->quantity);
    }

    /**
     * @return Product
     */
    public function getProduct(): Product
    {
        return $this->product;
    }

    /**
     * @param Product $product
     */
    public function setProduct(Product $product): void
    {
        $this->product = $product;
        $this->setUnitPrice($product->getPrice());
    }

    /**
     * @return Money
     */
    public function getUnitPrice(): Money
    {
        return $this->unitPrice;
    }

    /**
     * @param Money $unitPrice
     */
    public function setUnitPrice(Money $unitPrice): void
    {
        $this->unitPrice = $unitPrice;
    }
}
