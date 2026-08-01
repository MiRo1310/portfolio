<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Product;
use App\Enum\ProductSort;
use App\ValueObject\PaginatedResult;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Mapping\OrderBy;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Product>
 */
class ProductRepository extends ServiceEntityRepository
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

    public function findBySlug(string $slug): ?Product
    {
        return $this->createQueryBuilder('p')
            ->where('p.slug = :slug')
            ->setParameter('slug', $slug)
            ->getQuery()
            ->getOneOrNullResult();
    }

    public function findActive(): array
    {
        return $this->createActiveQueryBuilder()
            ->getQuery()
            ->getResult();
    }

}
