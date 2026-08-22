<?php

namespace App\Shop\Product\Repository;


use App\Interface\Specification;
use Doctrine\ORM\QueryBuilder;

readonly class ProductBySlugSpecification implements Specification
{
    public function __construct(private string $slug)
    {
    }

    public function getAlias(): string
    {
        return 'p';
    }

    public function buildQueryBuilder(QueryBuilder $qb): QueryBuilder
    {
        return $qb
            ->where("{$this->getAlias()}.slug = :slug")
            ->setParameter('slug', $this->slug);
    }
}
