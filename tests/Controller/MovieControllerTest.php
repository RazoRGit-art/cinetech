<?php

namespace App\Tests\Controller;

use App\Repository\CategoryRepository;
use App\Repository\MovieRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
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
        $this->loginAs($client, 'admin@cinetech.fr');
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
        $this->loginAs($client, 'admin@cinetech.fr');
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

    public function testFilterByMinimumRating(): void
    {
        $client = static::createClient();
        $repo = static::getContainer()->get(MovieRepository::class);
        $expected = \count(array_filter($repo->findAll(), fn ($m) => ($m->getRating() ?? -1) >= 4));
        self::assertGreaterThan(0, $expected);

        $crawler = $client->request('GET', '/catalogue?note=4');
        self::assertResponseIsSuccessful();
        self::assertCount($expected, $crawler->filter('h2'));
        self::assertSelectorTextContains('.filter-note a[aria-current]', '4+');

        // Combinable avec la catégorie.
        $category = static::getContainer()->get(CategoryRepository::class)->findOneBy([]);
        $inCategory = \count(array_filter($category->getMovies()->toArray(), fn ($m) => ($m->getRating() ?? -1) >= 4));
        $crawler = $client->request('GET', '/catalogue/categorie/'.$category->getId().'?note=4');
        self::assertCount($inCategory, $crawler->filter('h2'));

        // Valeur hors bornes ou invalide : refusée.
        $client->request('GET', '/catalogue?note=9');
        self::assertResponseStatusCodeSame(404);
        $client->request('GET', '/catalogue?note=abc');
        self::assertResponseStatusCodeSame(404);
    }

    public function testAdminRoutesAreLocked(): void
    {
        $client = static::createClient();
        $movie = static::getContainer()->get(MovieRepository::class)->findOneBy([]);

        // Visiteur : renvoyé vers la connexion.
        $client->request('GET', '/catalogue/nouveau');
        self::assertResponseRedirects('/login');

        // ROLE_USER : 403 sur toutes les routes d'administration.
        $this->loginAs($client, 'user@cinetech.fr');
        foreach (['/catalogue/nouveau', '/catalogue/'.$movie->getId().'/modifier', '/category', '/category/new'] as $url) {
            $client->request('GET', $url);
            self::assertResponseStatusCodeSame(403, $url);
        }
        $client->request('POST', '/catalogue/'.$movie->getId().'/supprimer');
        self::assertResponseStatusCodeSame(403);

        // Boutons d'administration masqués pour un simple utilisateur.
        $client->request('GET', '/catalogue/'.$movie->getId());
        self::assertSelectorNotExists('form[action$="/supprimer"]');
        self::assertSelectorTextNotContains('nav', 'Gérer les catégories');
    }

    public function testReviewIsLinkedToLoggedUserAndEscaped(): void
    {
        $client = static::createClient();
        $movie = static::getContainer()->get(MovieRepository::class)->findOneBy([]);
        $url = '/catalogue/'.$movie->getId();

        // Visiteur : pas de formulaire, et le POST direct renvoie vers la connexion.
        $client->request('GET', $url);
        self::assertSelectorNotExists('form[action$="/avis"]');
        $client->request('POST', $url.'/avis');
        self::assertResponseRedirects('/login');

        $this->loginAs($client, 'user@cinetech.fr');
        $client->request('GET', $url);
        $client->submitForm('Publier mon avis', ['review[rating]' => '9', 'review[content]' => 'court']);
        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('body', 'La note doit être comprise entre 0 et 5.');

        // XSS : le script est affiché comme du texte, jamais interprété.
        $payload = "<script>alert('XSS')</script> super film";
        $client->submitForm('Publier mon avis', ['review[rating]' => '4', 'review[content]' => $payload]);
        self::assertResponseRedirects($url, 303);
        $crawler = $client->followRedirect();
        self::assertSelectorTextContains('.review', $payload);
        self::assertStringContainsString('&lt;script&gt;', $client->getResponse()->getContent());
        self::assertCount(0, $crawler->filter('.review script'));
        self::assertSelectorTextContains('.review .meta', 'user');
    }

    private function loginAs(KernelBrowser $client, string $email): void
    {
        $client->loginUser(static::getContainer()->get(UserRepository::class)->findOneBy(['email' => $email]));
    }
}
