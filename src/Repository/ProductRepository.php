<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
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
        private function createActiveQueryBuilder (): QueryBuilder{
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
                ->getResult()
            ;
        }

        public function findBySlug(string $slug): ?Product{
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
                ->getResult()
            ;
        }

}
