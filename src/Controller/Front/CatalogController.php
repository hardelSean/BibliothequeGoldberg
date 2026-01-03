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

#[Route('/catalog')]
class CatalogController extends AbstractController
{
    #[Route('/', name: 'app_catalog_index', methods: ['GET'])]
    public function index(BookRepository $bookRepository, GenreRepository $genreRepository, Request $request): Response
    {
        $genreId = $request->query->get('genre');
        $searchTerm = $request->query->get('q'); // 'q' est le nom du champ input

        if ($genreId) {
            $books = $bookRepository->findBy(['genre' => $genreId], ['title' => 'ASC']);
        } elseif ($searchTerm) {
            // Utilisation de notre nouvelle méthode custom
            $books = $bookRepository->searchByTerm($searchTerm);
        } else {
            $books = $bookRepository->findBy([], ['id' => 'DESC']);
        }

        return $this->render('front/catalog/index.html.twig', [
            'books' => $books,
            'genres' => $genreRepository->findAll(),
            'currentGenre' => $genreId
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