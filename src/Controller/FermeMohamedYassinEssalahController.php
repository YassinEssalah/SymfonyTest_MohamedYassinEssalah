<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\FermeMohamedYassinEssalahRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\FermeMohamedYassinEssalah;
use App\Form\FermeMohamedYassinEssalahType;
use Symfony\Component\HttpFoundation\Request;

final class FermeMohamedYassinEssalahController extends AbstractController
{
    #[Route('/ferme', name: 'app_ferme')]
    public function index(): Response
    {
        return $this->render('ferme_mohamed_yassin_essalah/index.html.twig', [
            'controller_name' => 'FermeMohamedYassinEssalahController',
        ]);
    }

    #[Route('/showferme', name: 'app_showferme')]
    public function showFerme(FermeMohamedYassinEssalahRepository $fermeRepository): Response
    {
        $fermes = $fermeRepository->findAll();

        return $this->render('ferme_mohamed_yassin_essalah/showferme.html.twig', [
            'listferme' => $fermes,
        ]);
    }

    #[Route('/deleteferme/{id}', name: 'app_deleteferme')]
    public function deleteFerme( int $id,FermeMohamedYassinEssalahRepository $fermeRepository,ManagerRegistry $registry): Response {
        $em = $registry->getManager();
        $ferme = $fermeRepository->find($id);

        if (!$ferme) {
            throw $this->createNotFoundException('Ferme not found.');
        }

        $em->remove($ferme);
        $em->flush();

        return $this->redirectToRoute('app_showferme');
    }
}