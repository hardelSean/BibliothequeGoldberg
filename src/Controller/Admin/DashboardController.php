<?php

namespace App\Controller\Admin;

use App\Repository\BookRepository;
use App\Repository\LoanRepository;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin')]
#[IsGranted('ROLE_ADMIN')]
class DashboardController extends AbstractController
{
    #[Route('/', name: 'app_admin_dashboard')]
    public function index(
        BookRepository $bookRepo, 
        UserRepository $userRepo,
        LoanRepository $loanRepo
    ): Response
    {
        return $this->render('admin/dashboard/index.html.twig', [
            'countBooks' => $bookRepo->count([]),
            'countUsers' => $userRepo->count([]),
            'countLoans' => $loanRepo->count(['returnDate' => null]), // Emprunts en cours
        ]);
    }
}