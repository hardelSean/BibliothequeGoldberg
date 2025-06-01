<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdherentFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        for ($i = 0; $i < 30; $i++) {
            $adherent = new User();
            $adherent->setFirstName($faker->firstName);
            $adherent->setLastName($faker->lastName);
            $adherent->setEmail($faker->unique()->safeEmail);

            // Hasher le mot de passe
            $hashedPassword = $this->passwordHasher->hashPassword($adherent, 'password123');
            $adherent->setPassword($hashedPassword);

            $manager->persist($adherent);

            // Optionnel : garde une référence si utile pour emprunts
            $this->addReference('adherent_' . $i, $adherent);
        }

        $manager->flush();
    }
}
