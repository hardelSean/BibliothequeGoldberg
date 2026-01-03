<?php

namespace App\DataFixtures;

use App\Entity\Author;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;

class AuthorFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // On crée 10 auteurs
        for ($i = 0; $i < 10; $i++) {
            $author = new Author();
            
            // --- CORRECTION ICI ---
            // On remplace setPrenomNom() par les deux setters séparés
            $author->setFirstName($faker->firstName());
            $author->setLastName($faker->lastName());

            $manager->persist($author);

            // On garde la référence "author_0" car BookFixtures l'utilise
            $this->addReference('author_' . $i, $author);
        }

        $manager->flush();
    }
}