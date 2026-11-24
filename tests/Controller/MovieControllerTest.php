<?php

namespace App\Tests\Controller;

use App\Repository\CategoryRepository;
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

    public function testCreateValidatesThenPersistsAndFlashes(): void
    {
        $client = static::createClient();
        $category = static::getContainer()->get(CategoryRepository::class)->findOneBy([]);

        $client->request('GET', '/catalogue/nouveau');
        self::assertResponseIsSuccessful();

        // Formulaire vide + note hors bornes : erreurs serveur, 422.
        $client->submitForm('Enregistrer', ['movie[rating]' => '12']);
        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'Le titre est obligatoire.');
        self::assertSelectorTextContains('body', 'La note doit être comprise entre 0 et 5.');

        $client->submitForm('Enregistrer', [
            'movie[title]' => 'Film de test',
            'movie[duration]' => '100',
            'movie[releaseDate]' => '2024-05-01',
            'movie[rating]' => '4',
            'movie[category]' => (string) $category->getId(),
        ]);
        self::assertResponseRedirects('/catalogue', 303);
        $client->followRedirect();
        self::assertSelectorTextContains('body', 'Le film a bien été créé.');
        self::assertSelectorTextContains('h2', 'FILM DE TEST');
    }

    public function testEditAndDeleteWithCsrf(): void
    {
        $client = static::createClient();
        $repo = static::getContainer()->get(MovieRepository::class);
        $movie = $repo->findOneBy(['title' => 'Film de test']);
        $id = $movie->getId();

        $client->request('GET', "/catalogue/$id/modifier");
        $client->submitForm('Enregistrer', ['movie[title]' => 'Film modifié']);
        self::assertResponseRedirects("/catalogue/$id", 303);

        // GET interdit, POST sans jeton ignoré, POST avec jeton supprime.
        $client->request('GET', "/catalogue/$id/supprimer");
        self::assertResponseStatusCodeSame(405);

        $client->request('POST', "/catalogue/$id/supprimer");
        self::assertNotNull(static::getContainer()->get(MovieRepository::class)->find($id));

        $crawler = $client->request('GET', "/catalogue/$id");
        $client->submit($crawler->filter('form[action$="/supprimer"]')->form());
        self::assertResponseRedirects('/catalogue', 303);
        self::assertNull(static::getContainer()->get(MovieRepository::class)->find($id)); // conteneur rebooté : EM neuf
    }

    public function testFilterByCategory(): void
    {
        $client = static::createClient();
        $category = static::getContainer()->get(CategoryRepository::class)->findOneBy([]);

        $crawler = $client->request('GET', '/catalogue/categorie/'.$category->getId());
        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('nav a[aria-current="page"]', $category->getName());
        self::assertCount($category->getMovies()->count(), $crawler->filter('h2'));

        $client->request('GET', '/catalogue/categorie/999999');
        self::assertResponseStatusCodeSame(404);
    }
}
