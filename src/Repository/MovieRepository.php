<?php

namespace App\Repository;

use App\Entity\Category;
use App\Entity\Movie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Movie>
 */
class MovieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Movie::class);
    }

    /**
     * Films + catégorie hydratée en une seule requête (pas de N+1), optionnellement filtrés par catégorie.
     *
     * @return Movie[]
     */
    public function findAllWithCategory(?Category $category = null): array
    {
        $qb = $this->createQueryBuilder('m')
            ->innerJoin('m.category', 'c')
            ->addSelect('c')
            ->orderBy('m.id', 'DESC');

        if (null !== $category) {
            $qb->andWhere('c = :category')->setParameter('category', $category);
        }

        return $qb->getQuery()->getResult();
    }
}
