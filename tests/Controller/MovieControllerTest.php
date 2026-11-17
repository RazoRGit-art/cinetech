<?php

namespace App\Tests\Controller;

use App\Repository\MovieRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class MovieControllerTest extends WebTestCase
{
    public function testIndexListsMoviesFromDatabase(): void
    {
        $client = static::createClient();
        $client->request('GET', '/catalogue');

        self::assertResponseIsSuccessful();
        self::assertSelectorExists('h2');
    }

    public function testShowAndNotFound(): void
    {
        $client = static::createClient();
        $movie = static::getContainer()->get(MovieRepository::class)->findOneBy([]);

        $client->request('GET', '/catalogue/'.$movie->getId());
        self::assertResponseIsSuccessful();

        $client->request('GET', '/catalogue/999999');
        self::assertResponseStatusCodeSame(404);
    }
}
