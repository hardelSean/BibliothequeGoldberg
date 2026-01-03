<?php

namespace App\Controller\Front;

use App\Entity\Book;
use App\Repository\BookRepository;
use App\Repository\GenreRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Knp\Component\Pager\PaginatorInterface;

#[Route('/catalog')]
class CatalogController extends AbstractController
{
    #[Route('/catalog', name: 'app_catalog_index')]
    public function index(
        BookRepository $bookRepository,
        GenreRepository $genreRepository,
        Request $request,
        PaginatorInterface $paginator
    ): Response {
        // 1. On prépare la requête (Query) SANS l'exécuter tout de suite
        // On veut tous les livres, triés par les plus récents
        $queryBuilder = $bookRepository->createQueryBuilder('b')
            ->orderBy('b.id', 'DESC');

        // 2. Gestion de la Recherche (Si l'utilisateur a tapé quelque chose)
        $searchTerm = $request->query->get('q');
        if ($searchTerm) {
            $queryBuilder
                ->andWhere('b.title LIKE :term OR b.description LIKE :term')
                ->setParameter('term', '%' . $searchTerm . '%');
        }

        // 3. Gestion du filtre par Genre
        $genreId = $request->query->get('genre');
        $currentGenre = null;
        if ($genreId) {
            $currentGenre = $genreRepository->find($genreId);
            if ($currentGenre) {
                $queryBuilder
                    ->andWhere('b.genre = :genre')
                    ->setParameter('genre', $currentGenre);
            }
        }

        // 4. LA MAGIE : On transforme la requête en pages
        $pagination = $paginator->paginate(
            $queryBuilder->getQuery(), /* La requête */
            $request->query->getInt('page', 1), /* Le numéro de page (1 par défaut) */
            12 /* La limite : 12 livres par page */
        );

        return $this->render('front/catalog/index.html.twig', [
            // On passe 'pagination' à la vue au lieu de 'books'
            'pagination' => $pagination,
            'genres' => $genreRepository->findAll(),
            'currentGenre' => $currentGenre ? $currentGenre->getId() : null,
        ]);
    }

    #[Route('/book/{id}', name: 'app_catalog_show', methods: ['GET'])]
    public function show(Book $book): Response
    {
        // Symfony fait le find($id) tout seul grâce au ParamConverter

        return $this->render('front/catalog/show.html.twig', [
            'book' => $book,
        ]);
    }

    #[Route('/favorite/{id}', name: 'app_book_favorite')]
    #[IsGranted('ROLE_ADHERENT')]
    public function toggleFavorite(Book $book, EntityManagerInterface $em, Request $request): Response
    {
        /** @var \App\Entity\User $user */
        $user = $this->getUser();

        if ($user->getFavorites()->contains($book)) {
            $user->removeFavorite($book);
            $this->addFlash('success', 'Retiré de vos favoris.');
        } else {
            $user->addFavorite($book);
            $this->addFlash('success', 'Ajouté à vos favoris !');
        }

        $em->flush();

        // Redirection intelligente : on revient sur la page d'où on vient
        return $this->redirect($request->headers->get('referer'));
    }
}
