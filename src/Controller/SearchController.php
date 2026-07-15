<?php

namespace App\Controller;

use App\Exception\ApiException;
use App\Form\SearchType;
use App\Service\GeoLocationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/explore')]
final class SearchController extends AbstractController
{
    #[Route('/', name: 'app_explore_search')]
    public function searchLocation(Request $request, GeoLocationService $geoLocationService): Response
    {
        $form = $this->createForm(SearchType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $destination = trim(
                $form->get('destination')->getData()
            );
            try {
                $city = $geoLocationService->search($destination);
            } catch (ApiException $e) {
                $this->addFlash(
                    'danger',
                    'Le service de localisation est momentanément indisponible.'
                );
                return $this->redirectToRoute('app_home');
            }            
            if ($city === null) {
                $this->addFlash(
                    'warning',
                    'Aucune destination trouvée.'
                );
                return $this->redirectToRoute('app_home');
            }
            return $this->redirectToRoute(
                'app_explore_destination',
                [
                    'city' => $city->name
                ]
            );
        }
        return $this->redirectToRoute('app_home');
    }


    #[Route('/{city}', name: 'app_explore_destination')]
    public function destination(
        string $city,
        GeoLocationService $geoLocationService
    ): Response
    {
        $destination = $geoLocationService->search($city);
        if ($destination === null) {
            $this->addFlash(
                'warning',
                'Destination introuvable.'
            );
            return $this->redirectToRoute('app_home');
        }
        return $this->render('search/result.html.twig', [
            'city' => $destination,
        ]);
    }
}