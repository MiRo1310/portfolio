<?php

namespace App\Shop\Product\Repository;


use App\Interface\Specification;
use Doctrine\ORM\QueryBuilder;

readonly class ProductByIdSpecification implements Specification
{
    public function __construct(private int $id)
    {
    }

    public function getAlias(): string
    {
        return 'p';
    }

    public function buildQueryBuilder(QueryBuilder $qb): QueryBuilder
    {
        return $qb
            ->andWhere("{$this->getAlias()}.id = :id")
            ->setParameter('id', $this->id);
    }
}
