<?php

namespace App\Controller\Front;

use App\Entity\User;
use App\Form\ProfileType;
use App\Repository\LoanRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/account')]
#[IsGranted('ROLE_USER')] // Accessible aux Adhérents ET aux Admins
class AccountController extends AbstractController
{
    // 1. DASHBOARD
    #[Route('/', name: 'app_account_dashboard')]
    public function index(): Response
    {
        return $this->render('front/account/dashboard.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    // 2. MES EMPRUNTS (Le code qui avait disparu)
    #[Route('/loans', name: 'app_account_loans')]
    #[IsGranted('ROLE_ADHERENT')] // On restreint cette page aux adhérents (un admin n'emprunte pas)
    public function loans(LoanRepository $loanRepository): Response
    {
        $user = $this->getUser();

        // Emprunts en cours
        $currentLoans = $loanRepository->findBy([
            'borrower' => $user,
            'returnDate' => null 
        ]);

        // Historique
        $historyLoans = $loanRepository->createQueryBuilder('l')
            ->where('l.borrower = :user')
            ->andWhere('l.returnDate IS NOT NULL')
            ->setParameter('user', $user)
            ->orderBy('l.loanDate', 'DESC')
            ->getQuery()
            ->getResult();

        return $this->render('front/account/loans.html.twig', [
            'currentLoans' => $currentLoans,
            'historyLoans' => $historyLoans,
        ]);
    }

    // 3. MES FAVORIS
    #[Route('/favorites', name: 'app_account_favorites')]
    #[IsGranted('ROLE_ADHERENT')] // Idem, l'admin n'a pas de favoris "client"
    public function favorites(): Response
    {
        return $this->render('front/account/favorites.html.twig', [
            'user' => $this->getUser(),
        ]);
    }

    // 4. MON PROFIL (Nouveau)
    #[Route('/profile', name: 'app_account_profile', methods: ['GET', 'POST'])]
    public function profile(Request $request, EntityManagerInterface $em): Response
    {
        /** @var User $user */
        $user = $this->getUser();
        
        $form = $this->createForm(ProfileType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();
            
            $this->addFlash('success', 'Vos informations ont été mises à jour.');
            return $this->redirectToRoute('app_account_profile');
        }

        return $this->render('front/account/profile.html.twig', [
            'form' => $form,
        ]);
    }
}