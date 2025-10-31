<?php

namespace App\Controller;

use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class VoitureController extends AbstractController
{
    #[Route('/voitures', name: 'app_voiture')]
    public function listeVoiture(VoitureRepository $vr):Response
    {
        $voitures = $vr->findAll();
        return $this->render('voiture/listVoiture.html.twig', [
            'listeVoiture' => $voitures,
        ]);
    }
}
