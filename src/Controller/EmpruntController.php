<?php

namespace App\Controller;

use App\Entity\Emprunt;
use App\Form\EmpruntForm;
use App\Repository\BookRepository;
use App\Repository\EmpruntRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/emprunt')]
final class EmpruntController extends AbstractController
{
    #[Route(name: 'app_emprunt_index', methods: ['GET'])]
    public function index(EmpruntRepository $empruntRepository): Response
    {
        return $this->render('emprunt/index.html.twig', [
            'emprunts' => $empruntRepository->findAll(),
        ]);
    }

    #[Route('/emprunt/new/{id}', name: 'app_emprunt_new', methods: ['GET', 'POST'])]
    public function newEmprunt(
        int $id,
        BookRepository $bookRepository,
        EmpruntRepository $empruntRepository,
        EntityManagerInterface $entityManager
    ): Response
    {
        $book = $bookRepository->find($id);

        if (!$book) {
            throw $this->createNotFoundException('Livre non trouvé.');
        }

        // Vérifier qu'il y a des exemplaires disponibles
        if ($book->getNbExemplairesDispo() <= 0) {
            $this->addFlash('error', 'Aucun exemplaire disponible pour ce livre.');
            return $this->redirectToRoute('app_adherent_dashboard');
        }

        $adherent = $this->getUser();

        // Vérifier un emprunt actif pour ce livre
        $existingEmprunt = $empruntRepository->findOneBy([
            'adherent' => $adherent,
            'livre' => $book,
            'dateRetour' => null,
        ]);

        if ($existingEmprunt) {
            $this->addFlash('error', 'Vous avez déjà un emprunt actif pour ce livre.');
            return $this->redirectToRoute('app_adherent_dashboard');
        }

        // Créer l'objet Emprunt
        $emprunt = new Emprunt();
        $emprunt->setLivre($book);
        $emprunt->setAdherent($adherent);
        $emprunt->setDateEmprunt(new \DateTime());
        $emprunt->setDateRetour(null);


        // Décrémenter le nombre d'exemplaires disponibles
        $book->setNbExemplairesDispo($book->getNbExemplairesDispo() - 1);

        // Persister en base
        $entityManager->persist($emprunt);
        $entityManager->flush();

        $this->addFlash('success', 'Emprunt enregistré avec succès.');

        return $this->redirectToRoute('app_adherent_dashboard');
    }


    #[Route('/{id}', name: 'app_emprunt_show', methods: ['GET'])]
    public function show(Emprunt $emprunt): Response
    {
        return $this->render('emprunt/show.html.twig', [
            'emprunt' => $emprunt,
        ]);
    }

    #[Route('/{id}/edit', name: 'app_emprunt_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, Emprunt $emprunt, EntityManagerInterface $entityManager): Response
    {
        $form = $this->createForm(EmpruntForm::class, $emprunt);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_emprunt_index', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('emprunt/edit.html.twig', [
            'emprunt' => $emprunt,
            'form' => $form,
        ]);
    }

    #[Route('/{id}', name: 'app_emprunt_delete', methods: ['POST'])]
    public function delete(Request $request, Emprunt $emprunt, EntityManagerInterface $entityManager): Response
    {
        if ($this->isCsrfTokenValid('delete'.$emprunt->getId(), $request->getPayload()->getString('_token'))) {
            $entityManager->remove($emprunt);
            $entityManager->flush();
        }

        return $this->redirectToRoute('app_emprunt_index', [], Response::HTTP_SEE_OTHER);
    }

    #[Route('/emprunt/retourner/{id}', name: 'app_emprunt_retourner')]
    public function retournerEmprunt(
        int $id,
        EmpruntRepository $empruntRepository,
        EntityManagerInterface $em
    ): Response {
        $emprunt = $empruntRepository->find($id);

        if (!$emprunt || $emprunt->getAdherent() !== $this->getUser()) {
            throw $this->createNotFoundException('Emprunt introuvable ou non autorisé.');
        }

        if ($emprunt->getDateRetour() !== null) {
            $this->addFlash('warning', 'Ce livre a déjà été retourné.');
            return $this->redirectToRoute('app_adherent_emprunts');
        }

        $emprunt->setDateRetour(new \DateTime());

        // Ré-incrémenter le nombre d’exemplaires
        $livre = $emprunt->getLivre();
        $livre->setNbExemplairesDispo($livre->getNbExemplairesDispo() + 1);

        $em->flush();

        $this->addFlash('success', 'Livre retourné avec succès.');

        return $this->redirectToRoute('app_adherent_emprunts');
    }

}
