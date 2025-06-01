<?php

namespace App\Controller;

use App\Repository\BookRepository;
use App\Repository\GenreRepository;
use App\Repository\EmpruntRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\HttpFoundation\Response;

class AdherentController extends AbstractController
{
    #[Route('/adherent/dashboard', name: 'app_adherent_dashboard')]
    public function dashboard(Request $request, BookRepository $bookRepository, GenreRepository $genreRepository)
    {
        $genres = $genreRepository->findAll();

        $searchTitle = $request->query->get('title', '');
        $searchAuthor = $request->query->get('author', '');
        $searchGenre = $request->query->get('genre', '');

        $books = $bookRepository->findByFilters($searchTitle, $searchAuthor, $searchGenre);

        return $this->render('adherent/dashboard.html.twig', [
            'books' => $books,
            'genres' => $genres,
            'searchTitle' => $searchTitle,
            'searchAuthor' => $searchAuthor,
            'searchGenre' => $searchGenre,
        ]);
    }

    #[Route('/adherent/emprunts', name: 'app_adherent_emprunts')]
    public function mesEmprunts(EmpruntRepository $empruntRepository): Response
    {
        $user = $this->getUser();
        $emprunts = $empruntRepository->findBy(['adherent' => $user]);

        return $this->render('emprunt/mes_emprunts.html.twig', [
            'emprunts' => $emprunts,
        ]);
    }

}
