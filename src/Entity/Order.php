<?php

namespace App\Entity;

use App\Entity\ValueObject\Currency;
use App\Entity\ValueObject\Money;
use App\Repository\Order\OrderRepository;
use App\Shop\Order\Enum\OrderStatus;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Exception;

#[ORM\HasLifecycleCallbacks]
#[ORM\Entity(repositoryClass: OrderRepository::class)]
#[ORM\Table(name: 'orders')]
class Order
{
    use Timestampable;

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column(type: 'integer')]
    private ?int $id = null;

    #[ORM\ManyToOne(targetEntity: User::class)]
    private ?User $user = null;

    #[ORM\Column(type: 'string', unique: true, nullable: true)]
    private ?string $token = null;

    #[ORM\Column(type: 'enum', enumType: OrderStatus::class)]
    private OrderStatus $status = OrderStatus::CART;

    // cascade: neu zur Collection hinzugefügte OrderItems werden beim persist()/flush() der Order automatisch mit gespeichert
    // orphanRemoval: aus der Collection entfernte OrderItems werden automatisch aus der DB gelöscht, nicht nur die Verknüpfung aufgehoben
    #[ORM\OneToMany(targetEntity: OrderItem::class, mappedBy: 'order', cascade: ['persist'], orphanRemoval: true)]
    private Collection $orderItems;

    public function __construct()
    {
        $this->orderItems = new ArrayCollection();
    }

    /**
     * @return int|null
     */
    public function getId(): ?int
    {
        return $this->id;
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
     * @return string|null
     */
    public function getToken(): ?string
    {
        return $this->token;
    }

    /**
     * @param string|null $token
     */
    public function setToken(?string $token): void
    {
        $this->token = $token;
    }

    /**
     * @return ArrayCollection|Collection
     */
    public function getOrderItems(): ArrayCollection|Collection
    {
        return $this->orderItems;
    }

    /**
     * @param Collection $orderItems
     */
    public function addOrderItems(Collection $orderItems): void
    {
        foreach ($orderItems as $item) {
            $this->addOrderItem($item);
        }
    }

    public function addOrderItem(OrderItem $orderItem): void
    {
        $this->orderItems->add($orderItem);
        $orderItem->setOrder($this);
    }

    public function getItem(int $productId): ?OrderItem
    {
        foreach ($this->orderItems as $item) {
            if ($item->getProduct()->getId() === $productId) {
                return $item;
            }
        }
        return null;
    }

    /**
     * @return OrderStatus
     */
    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    /**
     * @param OrderStatus $status
     */
    public function setStatus(OrderStatus $status): void
    {
        $this->status = $status;
    }

    /**
     * @throws Exception
     */
    public function getSubtotal(): Money
    {
        $subTotal = 0;
        /** @var OrderItem $item */
        foreach ($this->orderItems as $item) {

            if ($item->getUnitPrice()->getCurrency()->value != Currency::EUR->value) {
                throw new Exception('Cart items must be in EUR currency');
            }
            $price = $item->getUnitPrice();
            $subTotal += $price->multiply($item->getQuantity())->getAmount();
        }
        return new Money($subTotal, Currency::EUR);
    }

    public function isEmpty(): bool
    {
        return $this->orderItems->count() === 0;
    }

    public function removeItem(OrderItem $orderItem): void
    {
        $this->orderItems->removeElement($orderItem);
    }

    public function clear(): void
    {
        $this->orderItems->clear();
    }

    public function hasItem(OrderItem $orderItem): bool
    {
        return $this->getItem($orderItem->getProduct()->getId()) !== null;
    }
}
