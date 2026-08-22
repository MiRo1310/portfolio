<?php

namespace App\Repository\Order;


use App\Interface\Specification;
use App\Shop\Order\Enum\OrderStatus;
use Doctrine\ORM\QueryBuilder;

readonly class OrderByTokenSpecification implements Specification
{
    public function __construct(private string $token)
    {
    }

    public function getAlias(): string
    {
        return 'o';
    }

    public function buildQueryBuilder(QueryBuilder $qb): QueryBuilder
    {
        return $qb
            ->andWhere("{$this->getAlias()}.token = :token")
            ->andWhere("{$this->getAlias()}.status = :status")
            ->andWhere("{$this->getAlias()}.user IS NULL")
            ->setParameter('status', OrderStatus::CART)
            ->setParameter('token', $this->token);
    }
}
