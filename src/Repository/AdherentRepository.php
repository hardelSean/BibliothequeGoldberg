<?php

namespace App\Repository;

use App\Entity\User;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<User>
 *
 * @method Adherent|null find($id, $lockMode = null, $lockVersion = null)
 * @method Adherent|null findOneBy(array $criteria, array $orderBy = null)
 * @method Adherent[]    findAll()
 * @method Adherent[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class AdherentRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, User::class);
    }

    /**
     * Récupère tous les adhérents avec leurs emprunts.
     *
     * @return User[]
     */
    public function findAllWithEmprunts(): array
    {
        return $this->createQueryBuilder('a')
            ->leftJoin('a.emprunts', 'e')
            ->addSelect('e')
            ->leftJoin('e.livre', 'l')
            ->addSelect('l')
            ->orderBy('a.firstName', 'ASC')
            ->getQuery()
            ->getResult();
    }

    // Tu peux ajouter ici d'autres méthodes personnalisées si besoin
}
