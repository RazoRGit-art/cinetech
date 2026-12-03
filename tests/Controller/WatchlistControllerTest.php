<?php

namespace App\Tests\Controller;

use App\Repository\MovieRepository;
use App\Repository\UserRepository;
use App\Repository\WatchlistItemRepository;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

final class WatchlistControllerTest extends WebTestCase
{
    public function testAnonymousIsRedirectedToLogin(): void
    {
        $client = static::createClient();
        $client->request('GET', '/watchlist');

        self::assertResponseRedirects('/login');
    }

    public function testOwnerSeesListWithStats(): void
    {
        $client = static::createClient();
        $client->loginUser(static::getContainer()->get(UserRepository::class)->findOneBy(['email' => 'user@cinetech.fr']));

        $crawler = $client->request('GET', '/watchlist');

        self::assertResponseIsSuccessful();
        self::assertCount(3, $crawler->filter('article.entry'));
        self::assertSelectorTextContains('.lede', '1/3 vus');
        self::assertSelectorTextContains('.lede', '33');
    }

    public function testOtherUserCannotEditOrDeleteItem(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $owner = $container->get(UserRepository::class)->findOneBy(['email' => 'user@cinetech.fr']);
        $item = $container->get(WatchlistItemRepository::class)->findOneBy(['owner' => $owner]);
        $client->loginUser($container->get(UserRepository::class)->findOneBy(['email' => 'admin@cinetech.fr']));

        $client->request('GET', '/watchlist/'.$item->getId().'/modifier');
        self::assertResponseStatusCodeSame(403);

        $client->request('POST', '/watchlist/'.$item->getId().'/retirer');
        self::assertResponseStatusCodeSame(403);

        // CSRF : une suppression ne passe jamais en GET.
        $client->request('GET', '/watchlist/'.$item->getId().'/retirer');
        self::assertResponseStatusCodeSame(405);
    }

    public function testAddEditThenRemoveMovie(): void
    {
        $client = static::createClient();
        $container = static::getContainer();
        $client->loginUser($container->get(UserRepository::class)->findOneBy(['email' => 'admin@cinetech.fr']));
        $movie = $container->get(MovieRepository::class)->findOneBy([]);

        $client->request('GET', '/catalogue/'.$movie->getId());
        $client->submitForm('Ajouter à ma watchlist');
        self::assertResponseRedirects('/watchlist', 303);
        $crawler = $client->followRedirect();
        self::assertSelectorTextContains('body', 'Film ajouté à ta watchlist.');
        self::assertCount(1, $crawler->filter('article.entry'));

        // Deuxième ajout : pas de doublon.
        $client->request('GET', '/catalogue/'.$movie->getId());
        $client->submitForm('Ajouter à ma watchlist');
        $crawler = $client->followRedirect();
        self::assertSelectorTextContains('body', 'déjà dans ta watchlist');
        self::assertCount(1, $crawler->filter('article.entry'));

        $client->click($crawler->selectLink('Modifier')->link());
        $client->submitForm('Enregistrer', ['watchlist_item[personalRating]' => '9']);
        self::assertResponseStatusCodeSame(422);
        $client->submitForm('Enregistrer', ['watchlist_item[status]' => 'vu', 'watchlist_item[personalRating]' => '5']);
        $crawler = $client->followRedirect();
        self::assertSelectorTextContains('.lede', '100');

        $client->submit($crawler->filter('form[action$="/retirer"]')->form());
        $crawler = $client->followRedirect();
        self::assertCount(0, $crawler->filter('article.entry'));
    }
}
