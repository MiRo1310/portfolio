<?php

namespace App\Repository\Order;


use App\Entity\User;
use App\Interface\Specification;
use App\Shop\Order\Enum\OrderStatus;
use Doctrine\ORM\QueryBuilder;

readonly class OrderByUserSpecification implements Specification
{
    public function __construct(private User $user)
    {
    }

    public function getAlias(): string
    {
        return 'o';
    }

    public function buildQueryBuilder(QueryBuilder $qb): QueryBuilder
    {
        return $qb
            ->andWhere("{$this->getAlias()}.user = :user")
            ->andWhere("{$this->getAlias()}.status = :status")
            ->setParameter('status', OrderStatus::CART)
            ->setParameter('userId', $this->user);
    }
}
