<?php

namespace App\Controller\Front;

use App\Repository\BookRepository;
use App\Repository\GenreRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(BookRepository $bookRepository, UserRepository $userRepository, GenreRepository $genreRepository): Response
    {
        // 1. Récupérer les 3 derniers livres ajoutés (Tri par ID décroissant)
        $latestBooks = $bookRepository->findBy([], ['id' => 'DESC'], 3);

        // 2. Compter pour les stats
        $bookCount = $bookRepository->count([]);
        $userCount = $userRepository->count([]);
        $genreCount = $genreRepository->count([]);

        return $this->render('home/index.html.twig', [
            'latestBooks' => $latestBooks,
            'bookCount' => $bookCount,
            'userCount' => $userCount,
            'genreCount' => $genreCount,
        ]);
    }
}