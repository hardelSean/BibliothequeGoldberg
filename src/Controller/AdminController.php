<?php

namespace App\Controller;

use App\Repository\AdherentRepository;
use App\Repository\EmpruntRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class AdminController extends AbstractController
{
    #[Route('/admin/dashboard', name: 'app_admin_dashboard')]
public function dashboard(EmpruntRepository $empruntRepo, AdherentRepository $adherentRepo): Response
{
    $empruntsEnCours = $empruntRepo->findEnCours();
    $empruntsRendus = $empruntRepo->findRendus();
    $adherents = $adherentRepo->findAllWithEmprunts();

    return $this->render('admin/dashboard.html.twig', [
        'empruntsEnCours' => $empruntsEnCours,
        'empruntsRendus' => $empruntsRendus,
        'adherents' => $adherents,
    ]);
}

}
