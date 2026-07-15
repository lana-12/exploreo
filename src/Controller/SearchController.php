<?php

namespace App\Controller;

use App\Form\SearchType;
use App\Service\GeoLocationService;
use App\Service\WeatherService;
use App\Exception\ApiException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/explore')]
final class SearchController extends AbstractController
{
    public function __construct(
        private readonly GeoLocationService $geoLocationService,
        private readonly WeatherService $weatherService
        ) {}


    #[Route('/', name: 'app_explore_search')]
    public function searchLocation(Request $request): Response
    {
        $form = $this->createForm(SearchType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $destination = trim(
                $form->get('destination')->getData()
            );
            try {
                $city = $this->geoLocationService->search($destination);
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
    public function destination(string $city,): Response
    {
        $destination = $this->geoLocationService->search($city);
        if ($destination === null) {
            $this->addFlash(
                'warning',
                'Destination introuvable.'
            );
            return $this->redirectToRoute('app_home');
        }

        $weather = $this->weatherService->getWeather(
            $destination->latitude,
            $destination->longitude
        );


        return $this->render('search/result.html.twig', [
            'city' => $destination,
            'weather' => $weather,
            
        ]);
    }
}