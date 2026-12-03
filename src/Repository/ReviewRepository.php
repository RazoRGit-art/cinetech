<?php

namespace App\Repository;

use App\Entity\Movie;
use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    /**
     * Avis d'un film, auteurs hydratés en une requête (pas de N+1), plus récents d'abord.
     *
     * @return Review[]
     */
    public function findByMovieWithAuthor(Movie $movie): array
    {
        return $this->createQueryBuilder('r')
            ->innerJoin('r.author', 'a')
            ->addSelect('a')
            ->andWhere('r.movie = :movie')
            ->setParameter('movie', $movie)
            ->orderBy('r.createdAt', 'DESC')
            ->addOrderBy('r.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
