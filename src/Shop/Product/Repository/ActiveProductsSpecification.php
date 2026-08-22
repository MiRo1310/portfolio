<?php

namespace App\Shop\Product\Repository;


use App\Interface\Specification;
use Doctrine\ORM\QueryBuilder;

readonly class ActiveProductsSpecification implements Specification
{

    public function getAlias(): string
    {
        return 'p';
    }

    public function buildQueryBuilder(QueryBuilder $qb): QueryBuilder
    {
        return $qb
            ->where("{$this->getAlias()}.stock > 0")
            ->orderBy("{$this->getAlias()}.id", 'ASC');
    }
}
