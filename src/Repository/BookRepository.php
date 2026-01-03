<?php

namespace App\Repository;

use App\Entity\Book;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Book>
 */
class BookRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Book::class);
    }

    //    /**
    //     * @return Book[] Returns an array of Book objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('b.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?Book
    //    {
    //        return $this->createQueryBuilder('b')
    //            ->andWhere('b.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }

    public function findByFilters(?string $title, ?string $author, ?string $genre)
    {
        $qb = $this->createQueryBuilder('l');

        if ($title) {
            $qb->andWhere('l.titre LIKE :title')
            ->setParameter('title', '%'.$title.'%');
        }

        if ($author) {
            $qb->join('l.author', 'a') // jointure avec Author
           ->andWhere('a.PrenomNom LIKE :author') // ou 'a.lastname', selon ton entité Author
           ->setParameter('author', '%' . $author . '%');
    }

        if ($genre) {
            $qb->join('l.genre', 'g')
            ->andWhere('g.id = :genre')
            ->setParameter('genre', $genre);
        }

        return $qb->getQuery()->getResult();
    }

    public function searchByTerm(string $term): array
    {
        return $this->createQueryBuilder('b')
            ->leftJoin('b.author', 'a') // Jointure pour chercher aussi dans le nom de l'auteur
            ->andWhere('b.title LIKE :term OR a.lastName LIKE :term OR a.firstName LIKE :term')
            ->setParameter('term', '%' . $term . '%')
            ->orderBy('b.title', 'ASC')
            ->getQuery()
            ->getResult();
    }

}
