<?php

namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Movie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');
        $faker->seed(42); // jeu d'essai reproductible

        $categories = [];
        foreach (['Action', 'Science-fiction', 'Thriller', 'Comédie', 'Drame', 'Animation'] as $name) {
            $category = (new Category())->setName($name);
            $manager->persist($category);
            $categories[] = $category;
        }

        for ($i = 0; $i < 30; ++$i) {
            $title = rtrim($faker->unique()->sentence(3), '.');
            $movie = (new Movie())
                ->setTitle($title)
                ->setSlug(strtolower(trim(preg_replace('/[^A-Za-z0-9]+/', '-', iconv('UTF-8', 'ASCII//TRANSLIT', $title)), '-')))
                ->setSynopsis($faker->optional(0.9)->paragraph())
                ->setDuration($faker->numberBetween(80, 180))
                ->setReleaseDate($faker->dateTimeBetween('-30 years'))
                ->setPressRating($faker->optional(0.8)->randomFloat(1, 1, 5))
                ->setPoster($faker->optional(0.7)->imageUrl(300, 450))
                ->setCategory($faker->randomElement($categories));
            $manager->persist($movie);
        }

        $manager->flush();
    }
}
