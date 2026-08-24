<?php

namespace App\Repository\Order;


use App\Interface\Specification;
use Doctrine\ORM\QueryBuilder;

readonly class WithOrderItemsSpecification implements Specification
{
    public function __construct(private Specification $inner)
    {
    }

    public function getAlias(): string
    {
        return $this->inner->getAlias();
    }

    public function buildQueryBuilder(QueryBuilder $qb): QueryBuilder
    {
        return $this->inner->buildQueryBuilder($qb)
            ->leftJoin("{$this->getAlias()}.orderItems", 'oi')
            ->addSelect('oi');
    }
}
