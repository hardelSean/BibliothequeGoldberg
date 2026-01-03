<?php

namespace App\Controller\Admin;

use App\Entity\Loan;
use App\Repository\LoanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/loans')]
#[IsGranted('ROLE_ADMIN')]
class LoanManagementController extends AbstractController
{
    #[Route('/', name: 'app_admin_loan_index')]
    public function index(LoanRepository $loanRepository): Response
    {
        // L'admin veut voir les emprunts en cours en premier
        // On sépare les actifs des archivés pour plus de clarté
        
        $activeLoans = $loanRepository->findBy(['returnDate' => null], ['loanDate' => 'DESC']);
        $historyLoans = $loanRepository->createQueryBuilder('l')
            ->where('l.returnDate IS NOT NULL')
            ->orderBy('l.returnDate', 'DESC')
            ->setMaxResults(50) // On limite l'historique pour ne pas surcharger
            ->getQuery()
            ->getResult();

        return $this->render('admin/loan/index.html.twig', [
            'activeLoans' => $activeLoans,
            'historyLoans' => $historyLoans
        ]);
    }

    // Action Admin : Forcer le retour d'un livre (quand l'adhérent le ramène au guichet)
    #[Route('/return/{id}', name: 'app_admin_loan_return')]
    public function adminReturn(Loan $loan, EntityManagerInterface $em): Response
    {
        if ($loan->getReturnDate()) {
            $this->addFlash('warning', 'Ce prêt est déjà clôturé.');
            return $this->redirectToRoute('app_admin_loan_index');
        }

        // 1. Marquer comme rendu
        $loan->setReturnDate(new \DateTime());

        // 2. Remettre le stock
        $book = $loan->getBook();
        $book->setAvailableCopies($book->getAvailableCopies() + 1);

        $em->flush();

        $this->addFlash('success', 'Retour confirmé : Le livre est de nouveau en rayon.');

        return $this->redirectToRoute('app_admin_loan_index');
    }
}