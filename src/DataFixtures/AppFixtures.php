<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use App\Entity\Review;
use App\Entity\User;
use App\Entity\WatchlistItem;
use App\Enum\WatchStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\String\Slugger\AsciiSlugger;

class AppFixtures extends Fixture
{
    public function __construct(
        private UserPasswordHasherInterface $hasher
    ) {}

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(42); // jeu d'essai reproductible
        $slugger = new AsciiSlugger('fr');

        $categories = [];
        foreach (['Science-Fiction', 'Action', 'Thriller', 'Comédie', 'Drame'] as $name) {
            $category = (new Category())->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        $movies = [];
        $prefixes = ['Le Dernier Train pour', 'L\'Ombre de', 'Les Nuits de', 'Le Secret de', 'Retour à', 'Mission', 'Il était une fois à', 'La Disparue de'];

        for ($i = 0; $i < 30; ++$i) {
            $title = $faker->randomElement($prefixes) . ' ' . $faker->unique()->city();
            $slug = $slugger->slug($title)->lower()->toString();

            $movie = (new Movie())
                ->setTitle($title)
                ->setSlug($slug)
                ->setSynopsis($faker->realText(300))
                ->setDuration($faker->numberBetween(80, 180))
                ->setReleaseDate(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-30 years')))
                ->setRating($faker->randomFloat(1, 1, 5))
                ->setPoster('https://picsum.photos/seed/' . $slug . '/400/600')
                ->setCategory($faker->randomElement($categories));
            $manager->persist($movie);
            $movies[] = $movie;
        }

        // Création du compte Administrateur
        $admin = new User();
        $admin->setEmail('admin@cinetech.fr')
            ->setRoles(['ROLE_ADMIN'])
            ->setPassword($this->hasher->hashPassword($admin, 'admin123'));
        $manager->persist($admin);

        // Création du compte Utilisateur standard
        $user = new User();
        $user->setEmail('user@cinetech.fr')
            ->setRoles(['ROLE_USER'])
            ->setPassword($this->hasher->hashPassword($user, 'user123'));
        $manager->persist($user);

        // Avis de démo, liés à leur auteur
        foreach ([[$user, 0, 5, 'Un classique, la fin m’a scotché.'], [$admin, 0, 4, 'Très bonne mise en scène, un peu long au milieu.'], [$user, 3, 2, 'Pas convaincu par le scénario.']] as [$author, $i, $rating, $content]) {
            $manager->persist((new Review($author, $movies[$i]))->setRating($rating)->setContent($content));
        }

        // Watchlist de démo : un film vu, un en cours, un à voir
        $manager->persist((new WatchlistItem($user, $movies[0]))->setStatus(WatchStatus::Watched)->setPersonalRating(4));
        $manager->persist((new WatchlistItem($user, $movies[1]))->setStatus(WatchStatus::Watching));
        $manager->persist(new WatchlistItem($user, $movies[2]));

        $manager->flush();
    }
}
