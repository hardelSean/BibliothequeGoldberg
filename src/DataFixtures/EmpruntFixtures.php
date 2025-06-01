<?php

namespace App\DataFixtures;

use App\Entity\Emprunt;
use App\Entity\User;
use App\Entity\Book;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;

class EmpruntFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = Factory::create('fr_FR');

        // Déterminer combien d'adhérents sont disponibles
        $nbAdherents = 30; // Ajustez selon le nombre réel créé dans AdherentFixtures
        
        for ($i = 0; $i < 70; $i++) {
            $emprunt = new Emprunt();

            try {
                $adherentIndex = $faker->numberBetween(0, $nbAdherents - 1);
                $adherent = $this->getReference('adherent_' . $adherentIndex, User::class);
                
                $livreIndex = $faker->numberBetween(0, 49);
                $livre = $this->getReference('livre_' . $livreIndex, Book::class);
            } catch (\Exception $e) {
                // Si une référence n'existe pas, on passe à l'itération suivante
                continue;
            }

            $emprunt->setAdherent($adherent);
            $emprunt->setLivre($livre);

            // Date d'emprunt dans les 60 derniers jours
            $dateEmprunt = $faker->dateTimeBetween('-60 days', 'now');
            $emprunt->setDateEmprunt($dateEmprunt);

            // Parfois dateRetour est null, sinon c'est une date entre dateEmprunt et maintenant
            if ($faker->boolean(70)) {
                $dateRetour = $faker->dateTimeBetween($dateEmprunt, 'now');
                $emprunt->setDateRetour($dateRetour);
            } else {
                $emprunt->setDateRetour(null);
            }

            $manager->persist($emprunt);
        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [
            AdherentFixtures::class,
            LivreFixtures::class,
        ];
    }
}