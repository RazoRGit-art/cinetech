<?php

declare(strict_types=1);

namespace App\Tests\Controller;

use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

/**
 * Ticket #02 (lenteur du catalogue) : verrouille l'absence de boucle N+1.
 * Le nombre de requêtes SQL ne doit pas grandir avec le nombre de films.
 */
final class CatalogueQueryCountTest extends WebTestCase
{
    public function testCatalogueUsesConstantNumberOfQueries(): void
    {
        $client = static::createClient();
        $movies = static::getContainer()->get(MovieRepository::class)->count([]);
        self::assertGreaterThan(10, $movies);

        $client->enableProfiler();
        $client->request('GET', '/catalogue');
        self::assertResponseIsSuccessful();

        // 1 requête pour les films + catégories, 1 pour la liste des catégories du filtre.
        $queries = $client->getProfile()->getCollector('db')->getQueryCount();
        self::assertLessThanOrEqual(3, $queries, "Boucle N+1 détectée : $queries requêtes pour $movies films.");
    }

    public function testMoviePageLoadsReviewsWithAuthorsInOneQuery(): void
    {
        $client = static::createClient();
        $movie = static::getContainer()->get(MovieRepository::class)->findOneBy([]);

        $client->enableProfiler();
        $client->request('GET', '/catalogue/'.$movie->getId());
        self::assertResponseIsSuccessful();

        // Film + catégorie, avis + auteurs : constant, quel que soit le nombre d'avis.
        self::assertLessThanOrEqual(4, $client->getProfile()->getCollector('db')->getQueryCount());
    }
}
