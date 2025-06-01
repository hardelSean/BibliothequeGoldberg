<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Genre;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class LivreFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Noms de genres utilisés dans les références
        $genreNoms = ['Roman', 'Science-fiction', 'Policier', 'Fantastique', 'Histoire', 'Biographie'];

        for ($i = 0; $i < 50; $i++) {
            $livre = new Book();
            $livre->setTitre($faker->sentence(3, true));
            $livre->setAuteur($faker->name);
            
            // ISBN aléatoire (format réaliste)
            $livre->setIsbn($faker->isbn13());
            
            // Date de publication aléatoire entre 1950 et maintenant
            $livre->setDatePublication($faker->dateTimeBetween('-75 years', 'now'));
            
            // Nombre d'exemplaires disponibles (entre 1 et 10)
            $livre->setNbExemplairesDispo($faker->numberBetween(1, 10));

            // Choix aléatoire d'un genre
            $genreNom = $faker->randomElement($genreNoms);
            $genreReference = 'genre_' . strtolower(str_replace(' ', '-', $genreNom));

            /** @var Genre $genre */
            $genre = $this->getReference($genreReference, Genre::class);
            $livre->setGenre($genre);

            $manager->persist($livre);
            
            // Ajouter une référence pour utiliser dans EmpruntFixtures
            $this->addReference('livre_' . $i, $livre);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            GenreFixtures::class,
        ];
    }
}