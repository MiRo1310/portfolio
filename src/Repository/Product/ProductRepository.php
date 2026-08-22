<?php

namespace App\Repository\Product;

use App\Entity\Product;
use App\Repository\SpecificationRepository;
use App\Shop\Product\Enum\ProductSort;
use App\Shop\ValueObject\PaginatedResult;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends SpecificationRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    private function createActiveQueryBuilder(): QueryBuilder
    {
        return $this->createQueryBuilder('p')
            ->where('p.stock > 0')
            ->orderBy('p.id', 'ASC');
    }

    public function findActiveByCategorySlug(string $categorySlug): array
    {
        return $this->createActiveQueryBuilder()
            ->innerJoin('p.categories', 'c')
            ->andWhere('c.slug = :slug')
            ->setParameter('slug', $categorySlug)
            ->getQuery()
            ->getResult();
    }

    public function countActiveByCategorySlug($path): int
    {
        return $this->createActiveQueryBuilder()
            ->select('COUNT(p.id)')
            ->innerJoin('p.categories', 'c')
            ->andWhere('c.slug = :slug')
            ->setParameter('slug', $path)
            ->getQuery()
            ->getSingleScalarResult();
    }

    public function findActiveByCategorySlugWithPagination(string $categorySlug, int $page, int $perPage, int $totalCount, ?ProductSort $sort): PaginatedResult
    {
        $queryBuilder = $this->createActiveQueryBuilder()
            ->innerJoin('p.categories', 'c')
            ->andWhere('c.slug = :slug')
            ->setParameter('slug', $categorySlug)
            ->setFirstResult(($page - 1) * $perPage)
            ->setMaxResults($perPage);

        if ($sort !== null) {
            $queryBuilder->orderBy($sort->field(), $sort->direction());
        }

        $items = $queryBuilder->getQuery()
            ->getResult();

        return new PaginatedResult($items, $page, $perPage, $totalCount, $sort);
    }
}
