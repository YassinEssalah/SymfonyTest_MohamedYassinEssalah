<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\AnimalMohamedYassinEssalahRepository;
use Doctrine\Persistence\ManagerRegistry;
use App\Entity\AnimalMohamedYassinEssalah;
use App\Form\AnimalMohamedYassinEssalahType;
use Symfony\Component\HttpFoundation\Request;

final class AnimalMohamedYassinEssalahController extends AbstractController
{
    #[Route('/animal/mohamed/yassin/essalah', name: 'app_animal_mohamed_yassin_essalah')]
    public function index(): Response
    {
        return $this->render('animal_mohamed_yassin_essalah/index.html.twig', [
            'controller_name' => 'AnimalMohamedYassinEssalahController',
        ]);
    }

    #[Route('/showanimal', name: 'app_showanimal')]
    public function showAnimal(AnimalMohamedYassinEssalahRepository $animalRepository): Response
    {
        $animals = $animalRepository->findAll();

        return $this->render('animal_mohamed_yassin_essalah/showanimal.html.twig', [
            'listanimal' => $animals,
        ]);
    }

    #[Route('/detailsanimal/{id}', name: 'app_detailsanimal')]
    public function detailsAnimal(AnimalMohamedYassinEssalahRepository $animalRepository, int $id): Response
    {
        $animal = $animalRepository->find($id);

        if (!$animal) {
            throw $this->createNotFoundException('Animal not found.');
        }

        return $this->render('animal_mohamed_yassin_essalah/detailsanimal.html.twig', [
            'controller_name' => 'AnimalMohamedYassinEssalahController',
            'detail' => $animal,
        ]);
    }

    #[Route('/addformanimals', name: 'app_addformanimals')]
    public function addFormAnimals(Request $request, ManagerRegistry $registry): Response
    {
        $em = $registry->getManager();
        $animal = new AnimalMohamedYassinEssalah();

        // use the generated form class (not createFormBuilder)
        $form = $this->createForm(AnimalMohamedYassinEssalahType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($animal);
            $em->flush();

            return $this->redirectToRoute('app_showanimal');
        }

        return $this->render('animal_mohamed_yassin_essalah/addformanimals.html.twig', [
            'f' => $form->createView(),
        ]);
    }

   
}
