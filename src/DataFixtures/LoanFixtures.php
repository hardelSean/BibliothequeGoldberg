<?php

namespace App\DataFixtures;

use App\Entity\Loan;
use App\Entity\User;
use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class LoanFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // On suppose qu'il y a environ 30 utilisateurs créés dans BorrowerFixtures
        $userCount = 30;

        for ($i = 0; $i < 70; $i++) {
            $loan = new Loan();

            // 1. Gestion de l'Emprunteur (Borrower)
            // Attention : Assure-toi que dans UserFixtures tu as bien fait :
            // $this->addReference('user_' . $i, $user);
            $randomUserIndex = $faker->numberBetween(0, $userCount - 1);

            /** @var User $borrower */
            // Utilise bien 'borrower_' comme défini dans BorrowerFixtures
            $borrower = $this->getReference('borrower_' . $randomUserIndex, User::class);
            $loan->setBorrower($borrower);

            // 2. Gestion du Livre (Book)
            // On prend un index au hasard (BookFixtures en a créé 50, de 0 à 49)
            $randomBookIndex = $faker->numberBetween(0, 49);

            /** @var Book $book */
            // Important : On utilise 'book_' car c'est ce qu'on a mis dans BookFixtures.php
            $book = $this->getReference('book_' . $randomBookIndex, Book::class);
            $loan->setBook($book); // Ancien setLivre

            // 3. Dates (LoanDate et ReturnDate)
            // Date d'emprunt aléatoire dans les 2 derniers mois
            $loanDate = $faker->dateTimeBetween('-60 days', 'now');
            $loan->setLoanDate($loanDate); // Ancien setDateEmprunt

            // Logique de retour :
            // 70% de chance que le livre soit rendu
            if ($faker->boolean(70)) {
                // La date de retour doit être APRES la date d'emprunt
                $returnDate = $faker->dateTimeBetween($loanDate, 'now');
                $loan->setReturnDate($returnDate); // Ancien setDateRetour
            } else {
                // Le livre n'est pas encore rendu
                $loan->setReturnDate(null);
            }

            $manager->persist($loan);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            BorrowerFixtures::class,
            BookFixtures::class,
        ];
    }
}
