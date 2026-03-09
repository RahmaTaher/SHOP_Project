<?php

namespace App\Repository;

use App\Entity\Order;
use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class OrderRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Order::class);
    }

    public function findByUser(User $user): array
    {
        return $this->createQueryBuilder('o')
            ->where('o.user = :user')
            ->setParameter('user', $user)
            ->orderBy('o.createdAt', 'DESC')
            ->getQuery()
            ->getResult();
    }

    public function getRevenueByMonth(): array
    {
        return $this->createQueryBuilder('o')
            ->select('YEAR(o.paidAt) as year, MONTH(o.paidAt) as month, SUM(o.totalPrice) as revenue, COUNT(o.id) as count')
            ->where('o.status = :status')
            ->setParameter('status', Order::STATUS_PAID)
            ->groupBy('year, month')
            ->orderBy('year', 'DESC')
            ->addOrderBy('month', 'DESC')
            ->setMaxResults(12)
            ->getQuery()
            ->getResult();
    }
}
