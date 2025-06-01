<?php

namespace App\Repository;

use App\Entity\Emprunt;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Emprunt>
 */
class EmpruntRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Emprunt::class);
    }

    //    /**
    //     * @return Emprunt[] Returns an array of Emprunt objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('e.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Emprunt
    //    {
    //        return $this->createQueryBuilder('e')
    //            ->andWhere('e.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    // src/Repository/EmpruntRepository.php

    public function findEnCours(): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.dateRetour IS NULL')
            ->getQuery()
            ->getResult();
    }

    // public function findEnRetard(): array
    // {
    //     return $this->createQueryBuilder('e')
    //         ->where('e.dateRetour IS NULL')
    //         ->andWhere('e.dateFin < :today')
    //         ->setParameter('today', new \DateTime())
    //         ->getQuery()
    //         ->getResult();
    // }

    public function findRendus(): array
    {
        return $this->createQueryBuilder('e')
            ->where('e.dateRetour IS NOT NULL')
            ->getQuery()
            ->getResult();
    }


}
