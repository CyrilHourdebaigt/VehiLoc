<?php

namespace App\Controller;

use App\Repository\VoitureRepository;
use App\Entity\Voiture;
use App\Form\VoitureType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VoituresController extends AbstractController
{
    #[Route('/voitures', name: 'app_accueil')]
    public function index(VoitureRepository $voitureRepository): Response
    {
        // Récupérer toutes les voitures
        $voitures = $voitureRepository->findAll();

        return $this->render('accueil.html.twig', [
            'voitures' => $voitures,
        ]);
    }


    #[Route('/voiture/{id}', name: 'voiture_show', requirements: ['id' => '\d+'])]
    public function show(Voiture $voiture = null): Response
    {
        if (!$voiture) {
            // si l'id n'existe pas en base
            return $this->redirectToRoute('app_accueil');
        }

        return $this->render('voitures/show.html.twig', [
            'voiture' => $voiture,
        ]);
    }


    #[Route('/voiture/{id}/supprimer', name: 'voiture_delete', requirements: ['id' => '\d+'])]
    public function delete(Voiture $voiture = null, EntityManagerInterface $em): Response
    {
        if (!$voiture) {
            // Si l'ID n'existe pas
            return $this->redirectToRoute('app_accueil');
        }

        $em->remove($voiture);
        $em->flush();

        return $this->redirectToRoute('app_accueil');
    }


    #[Route('/voiture/ajouter', name: 'voiture_add')]
    public function add(Request $request, EntityManagerInterface $em): Response
    {
        $voiture = new Voiture();

        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($voiture);
            $em->flush();

            // redirige vers la page détail de la voiture créée
            return $this->redirectToRoute('voiture_show', ['id' => $voiture->getId()]);
        }

        return $this->render('voitures/new.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
