<?php

namespace App\Controller\Front;

use App\Repository\BookRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(BookRepository $bookRepository, UserRepository $userRepository): Response
    {
        // Récupération des vraies statistiques
        $bookCount = $bookRepository->count([]);
        $userCount = $userRepository->count([]);
        
        // On récupère les 3 derniers livres ajoutés pour les afficher en vitrine
        // (Assure-toi d'avoir une méthode findBy ou utilise celle par défaut avec des critères)
        $latestBooks = $bookRepository->findBy([], ['id' => 'DESC'], 3);

        return $this->render('home/index.html.twig', [
            'bookCount' => $bookCount,
            'userCount' => $userCount,
            'latestBooks' => $latestBooks,
        ]);
    }
}