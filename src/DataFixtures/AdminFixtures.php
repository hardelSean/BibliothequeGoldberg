<?php

namespace App\DataFixtures;

use App\Entity\User;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AdminFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        // Création d'un super admin
        $admin = new User();
        $admin->setFirstName('Jean');
        $admin->setLastName('Bibliothécaire');
        $admin->setEmail('admin@bibliotheque.com');
        $admin->setRoles(['ROLE_ADMIN']);

        $hash = $this->passwordHasher->hashPassword($admin, 'admin123');
        $admin->setPassword($hash);

        $manager->persist($admin);

        $manager->flush();
    }
}