<?php

namespace App\DataFixtures;

use App\Entity\Genre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class GenreFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $genres = ['Roman', 'Science-fiction', 'Policier', 'Fantastique', 'Histoire', 'Biographie'];

        foreach ($genres as $nom) {
            $genre = new Genre();
            $genre->setName($nom);
            $manager->persist($genre);

            // Utiliser le même format de clé que dans LivreFixtures
            $referenceKey = 'genre_' . strtolower(str_replace(' ', '-', $nom));
            $this->addReference($referenceKey, $genre);
        }

        $manager->flush();
    }
}
