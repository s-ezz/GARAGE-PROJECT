<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Form\VoitureType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VoitureController extends AbstractController
{
    // Page "Vente" - Liste toutes les voitures
    #[Route('/vente', name: 'app_vente')]
    public function liste(EntityManagerInterface $em): Response
    {
        // Récupère toutes les voitures de la base de données
        $voitures = $em->getRepository(Voiture::class)->findAll();

        return $this->render('voiture/liste.html.twig', [
            'voitures' => $voitures
        ]);
    }

    // Page détail d'une voiture
    #[Route('/voiture/{id}', name: 'app_voiture_detail', requirements: ['id' => '\d+'])]
    public function detail(int $id, EntityManagerInterface $em): Response
    {
        // Récupère UNE voiture par son ID
        $voiture = $em->getRepository(Voiture::class)->find($id);

        // Si la voiture n'existe pas, erreur 404
        if (!$voiture) {
            throw $this->createNotFoundException('Voiture non trouvée');
        }

        return $this->render('voiture/detail.html.twig', [
            'voiture' => $voiture
        ]);
    }

    // Page pour ajouter une voiture
    #[Route('/voiture/ajouter', name: 'app_voiture_ajouter')]
    public function ajouter(Request $request, EntityManagerInterface $em): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // Sauvegarde dans la base de données
            $em->persist($voiture);
            $em->flush();

            // Message de confirmation
            $this->addFlash('success', 'Voiture ajoutée avec succès !');

            // Redirige vers la page "Vente"
            return $this->redirectToRoute('app_vente');
        }

        return $this->render('voiture/ajouter.html.twig', [
            'form' => $form
        ]);
    }
}
