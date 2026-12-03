<?php

namespace App\Repository;

use App\Entity\User;
use App\Entity\WatchlistItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<WatchlistItem>
 */
class WatchlistItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, WatchlistItem::class);
    }

    /**
     * La liste d'un utilisateur, films hydratés en une requête.
     *
     * @return WatchlistItem[]
     */
    public function findByOwnerWithMovie(User $owner): array
    {
        return $this->createQueryBuilder('w')
            ->innerJoin('w.movie', 'm')
            ->addSelect('m')
            ->andWhere('w.owner = :owner')
            ->setParameter('owner', $owner)
            ->orderBy('w.id', 'DESC')
            ->getQuery()
            ->getResult();
    }
}
