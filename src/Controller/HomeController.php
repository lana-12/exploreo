<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/')]
final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {

        //   $this->addFlash(
        //     'success',
        //     'Bienvenue sur Exploreo 🚀'
        // );
        return $this->render('home/index.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }
    #[Route('/temporaryRoad', name: 'app_temporary_road')]
    public function temporaryRoad(): Response
    {

         $this->addFlash(
            'info',
            'La connexion utilisateur sera disponible prochainement.'
        );

        return $this->redirectToRoute('app_home');
    }
}
