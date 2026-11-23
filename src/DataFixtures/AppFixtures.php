<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\String\Slugger\AsciiSlugger;

class AppFixtures extends Fixture
{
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

        $prefixes = ['Le Dernier Train pour', 'L\'Ombre de', 'Les Nuits de', 'Le Secret de', 'Retour à', 'Mission', 'Il était une fois à', 'La Disparue de'];

        for ($i = 0; $i < 30; ++$i) {
            $title = $faker->randomElement($prefixes).' '.$faker->unique()->city();
            $slug = $slugger->slug($title)->lower()->toString();

            $movie = (new Movie())
                ->setTitle($title)
                ->setSlug($slug)
                ->setSynopsis($faker->realText(300))
                ->setDuration($faker->numberBetween(80, 180))
                ->setReleaseDate(\DateTimeImmutable::createFromMutable($faker->dateTimeBetween('-30 years')))
                ->setRating($faker->randomFloat(1, 1, 5))
                ->setPoster('https://picsum.photos/seed/'.$slug.'/400/600')
                ->setCategory($faker->randomElement($categories));
            $manager->persist($movie);
        }

        $manager->flush();
    }
}
