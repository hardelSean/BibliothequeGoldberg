<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class BorrowerFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 30; $i++) {
            $borrower = new User();
            $borrower->setFirstName($faker->firstName());
            $borrower->setLastName($faker->lastName());
            $borrower->setEmail($faker->unique()->email());
            $borrower->setRoles(['ROLE_ADHERENT']); // Rôle explicite

            // Mot de passe crypté
            $hash = $this->passwordHasher->hashPassword($borrower, 'password123');
            $borrower->setPassword($hash);

            $manager->persist($borrower);

            // Création de la référence pour LoanFixtures
            // On utilise 'borrower_' pour être clair
            $this->addReference('borrower_' . $i, $borrower);
        }

        $manager->flush();
    }
}