<?php

namespace App\Repository\Order;

use App\Entity\Order;
use App\Repository\SpecificationRepository;
use Doctrine\Persistence\ManagerRegistry;

class OrderRepository extends SpecificationRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }
}
