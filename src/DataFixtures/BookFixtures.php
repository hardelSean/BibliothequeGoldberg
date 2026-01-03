<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Genre;
use App\Entity\Author;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class BookFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // On garde le locale français pour avoir des titres et descriptions en français
        $faker = Factory::create('fr_FR');

        // Liste des genres (doit correspondre à ce qui est créé dans GenreFixtures)
        $genreNames = ['Roman', 'Science-fiction', 'Policier', 'Fantastique', 'Histoire', 'Biographie'];

        for ($i = 0; $i < 50; $i++) {
            $book = new Book();
            
            // --- 1. Titre, ISBN et DESCRIPTION ---
            $book->setTitle($faker->sentence(3, true));
            $book->setIsbn($faker->isbn13());
            
            // Ajout de la description (environ 3 paragraphes pour faire un résumé réaliste)
            $book->setDescription($faker->paragraph(3)); 

            // --- 2. Dates et Exemplaires ---
            $book->setPublicationDate($faker->dateTimeBetween('-75 years', 'now'));
            $book->setAvailableCopies($faker->numberBetween(1, 10));

            // --- 3. Relation Author (ManyToOne) ---
            $randomIndex = $faker->numberBetween(0, 9);
            
            /** @var Author $author */
            $author = $this->getReference('author_' . $randomIndex, Author::class);
            $book->setAuthor($author);

            // --- 4. Relation Genre (ManyToOne) ---
            $randomGenreName = $faker->randomElement($genreNames);
            $genreReferenceKey = 'genre_' . strtolower(str_replace(' ', '-', $randomGenreName));
            
            /** @var Genre $genre */
            $genre = $this->getReference($genreReferenceKey, Genre::class);
            $book->setGenre($genre);

            $manager->persist($book);

            $this->addReference('book_' . $i, $book);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            GenreFixtures::class,
            AuthorFixtures::class,
        ];
    }
}