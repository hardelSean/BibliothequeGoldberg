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
        // On garde le locale français pour avoir des titres de livres en français
        $faker = Factory::create('fr_FR');

        // Liste des genres (doit correspondre à ce qui est créé dans GenreFixtures)
        $genreNames = ['Roman', 'Science-fiction', 'Policier', 'Fantastique', 'Histoire', 'Biographie'];

        for ($i = 0; $i < 50; $i++) {
            $book = new Book();
            
            // --- 1. Titre et ISBN ---
            $book->setTitle($faker->sentence(3, true)); // Ancien setTitre
            $book->setIsbn($faker->isbn13());

            // --- 2. Dates et Exemplaires ---
            $book->setPublicationDate($faker->dateTimeBetween('-75 years', 'now')); // Ancien setDatePublication
            $book->setAvailableCopies($faker->numberBetween(1, 10)); // Ancien setNbExemplairesDispo

            // --- 3. Relation Author (ManyToOne) ---
            // On choisit un index au hasard entre 0 et 9 (selon ton AuthorFixtures)
            $randomIndex = $faker->numberBetween(0, 9);
            
            /** @var Author $author */
            // On récupère la référence créée dans AuthorFixtures
            $author = $this->getReference('author_' . $randomIndex, Author::class);
            $book->setAuthor($author);

            // --- 4. Relation Genre (ManyToOne) ---
            // On prend un nom au hasard pour reconstruire la clé de référence (ex: 'genre_roman')
            $randomGenreName = $faker->randomElement($genreNames);
            $genreReferenceKey = 'genre_' . strtolower(str_replace(' ', '-', $randomGenreName));
            
            /** @var Genre $genre */
            $genre = $this->getReference($genreReferenceKey, Genre::class);
            $book->setGenre($genre);

            $manager->persist($book);

            // On crée une référence pour pouvoir créer des Emprunts (Loans) plus tard
            // IMPORTANT : j'ai renommé 'livre_' en 'book_' pour la cohérence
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
