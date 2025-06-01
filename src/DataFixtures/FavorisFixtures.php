<?php

namespace App\DataFixtures;

use App\Entity\User;
use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class FavorisFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        // Récupérer tous les utilisateurs
        $users = $manager->getRepository(User::class)->findAll();

        // Récupérer tous les livres
        $books = $manager->getRepository(Book::class)->findAll();

        // Pour chaque utilisateur, ajouter quelques livres en favoris
        foreach ($users as $user) {
            $favoris = array_rand($books, rand(1, 3)); // 1 à 3 livres aléatoires
            if (!is_array($favoris)) {
                $favoris = [$favoris];
            }

            foreach ($favoris as $index) {
                $user->addFavori($books[$index]);
            }

            $manager->persist($user);
        }

        $manager->flush();
    }

    // Pour s'assurer que les livres et users existent déjà
    public function getDependencies(): array
    {
        return [
            AdherentFixtures::class,
            LivreFixtures::class,
        ];
    }
}
