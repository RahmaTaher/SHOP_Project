<?php

namespace App\Repository;

use App\Entity\Product;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;
use Doctrine\ORM\QueryBuilder;

class ProductRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Product::class);
    }

    public function findActiveProducts(): QueryBuilder
    {
        return $this->createQueryBuilder('p')
            ->where('p.isActive = true')
            ->orderBy('p.createdAt', 'DESC');
    }

    public function findFeatured(int $limit = 8): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isActive = true AND p.isFeatured = true')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findByFilters(array $filters = []): QueryBuilder
    {
        $qb = $this->createQueryBuilder('p')
            ->leftJoin('p.category', 'c')
            ->leftJoin('p.variants', 'v')
            ->where('p.isActive = true');

        if (!empty($filters['category'])) {
            $qb->andWhere('c.slug = :category')
               ->setParameter('category', $filters['category']);
        }

        if (!empty($filters['gender'])) {
            $qb->andWhere('p.gender = :gender OR p.gender = :unisex')
               ->setParameter('gender', $filters['gender'])
               ->setParameter('unisex', 'unisex');
        }

        if (!empty($filters['size'])) {
            $qb->andWhere('v.size = :size AND v.stock > 0')
               ->setParameter('size', $filters['size']);
        }

        if (!empty($filters['minPrice'])) {
            $qb->andWhere('COALESCE(p.salePrice, p.price) >= :minPrice')
               ->setParameter('minPrice', $filters['minPrice']);
        }

        if (!empty($filters['maxPrice'])) {
            $qb->andWhere('COALESCE(p.salePrice, p.price) <= :maxPrice')
               ->setParameter('maxPrice', $filters['maxPrice']);
        }

        if (!empty($filters['search'])) {
            $qb->andWhere('p.name LIKE :search OR p.description LIKE :search OR p.brand LIKE :search')
               ->setParameter('search', '%' . $filters['search'] . '%');
        }

        if (!empty($filters['onSale'])) {
            $qb->andWhere('p.salePrice IS NOT NULL');
        }

        $sort = $filters['sort'] ?? 'newest';
        match($sort) {
            'price_asc'  => $qb->orderBy('COALESCE(p.salePrice, p.price)', 'ASC'),
            'price_desc' => $qb->orderBy('COALESCE(p.salePrice, p.price)', 'DESC'),
            'name'       => $qb->orderBy('p.name', 'ASC'),
            default      => $qb->orderBy('p.createdAt', 'DESC'),
        };

        return $qb->distinct();
    }

    public function findNewArrivals(int $limit = 8): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isActive = true')
            ->orderBy('p.createdAt', 'DESC')
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }

    public function findSimilar(Product $product, int $limit = 4): array
    {
        return $this->createQueryBuilder('p')
            ->where('p.isActive = true')
            ->andWhere('p.category = :category')
            ->andWhere('p.id != :id')
            ->setParameter('category', $product->getCategory())
            ->setParameter('id', $product->getId())
            ->setMaxResults($limit)
            ->getQuery()
            ->getResult();
    }
}
