<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Faker\Factory;

class FavoriteFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // On a créé 30 adhérents dans BorrowerFixtures (index de 0 à 29)
        // On a créé 50 livres dans BookFixtures (index de 0 à 49)

        for ($i = 0; $i < 30; $i++) {
            // On récupère l'adhérent via sa référence
            /** @var User $borrower */
            $borrower = $this->getReference('borrower_' . $i, User::class);

            // On va lui ajouter entre 0 et 3 favoris au hasard
            $nbFavoris = $faker->numberBetween(0, 3);

            for ($j = 0; $j < $nbFavoris; $j++) {
                $randomBookIndex = $faker->numberBetween(0, 49);
                
                /** @var Book $book */
                $book = $this->getReference('book_' . $randomBookIndex, Book::class);

                // Utilisation de la nouvelle méthode en anglais
                $borrower->addFavorite($book); 
            }

            $manager->persist($borrower);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            BorrowerFixtures::class, // Le nouveau nom de tes fixtures d'adhérents
            BookFixtures::class,     // Le nouveau nom de tes fixtures de livres
        ];
    }
}