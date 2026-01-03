<?php

namespace App\Controller\Front;

use App\Entity\Book;
use App\Entity\Loan;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/loan')]
#[IsGranted('ROLE_ADHERENT')] // Seuls les adhérents peuvent emprunter
class LoanController extends AbstractController
{
    #[Route('/borrow/{id}', name: 'app_loan_create')]
    public function borrow(Book $book, EntityManagerInterface $em): Response
    {
        // 1. Vérifier le stock
        if ($book->getAvailableCopies() <= 0) {
            $this->addFlash('warning', 'Désolé, ce livre n\'est plus disponible pour le moment.');
            return $this->redirectToRoute('app_catalog_show', ['id' => $book->getId()]);
        }

        // 2. Vérifier si l'utilisateur a déjà ce livre en cours d'emprunt (Optionnel mais conseillé)
        // (Tu pourras ajouter cette logique plus tard si tu veux)

        // 3. Créer l'emprunt
        $loan = new Loan();
        $loan->setBook($book);
        $loan->setBorrower($this->getUser());
        $loan->setLoanDate(new \DateTime());
        
        // 4. Décrémenter le stock
        $book->setAvailableCopies($book->getAvailableCopies() - 1);

        // 5. Sauvegarder
        $em->persist($loan);
        $em->persist($book); // On sauvegarde aussi le livre car le stock a changé
        $em->flush();

        $this->addFlash('success', 'Livre emprunté avec succès ! Bonne lecture.');

        return $this->redirectToRoute('app_account_loans');
    }

    #[Route('/return/{id}', name: 'app_loan_return')]
    public function return(Loan $loan, EntityManagerInterface $em): Response
    {
        // Sécurité : Vérifier que c'est bien l'emprunt de l'utilisateur connecté
        if ($loan->getBorrower() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        if ($loan->getReturnDate() !== null) {
            $this->addFlash('warning', 'Ce livre a déjà été rendu.');
            return $this->redirectToRoute('app_account_loans');
        }

        // 1. Mettre la date de retour
        $loan->setReturnDate(new \DateTime());

        // 2. Incrémenter le stock du livre
        $book = $loan->getBook();
        $book->setAvailableCopies($book->getAvailableCopies() + 1);

        // 3. Sauvegarder
        $em->flush(); // Pas besoin de persist car les objets existent déjà

        $this->addFlash('success', 'Livre rendu. Merci !');

        return $this->redirectToRoute('app_account_loans');
    }
}