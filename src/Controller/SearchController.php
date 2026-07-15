<?php

namespace App\Controller;

use App\Form\SearchType;
use App\Service\GeoLocationService;
use App\Service\WeatherService;
use App\Exception\GeoLocationApiException;
use App\Exception\WeatherApiException;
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
            } catch (GeoLocationApiException $e) {
                $this->addFlash(
                    'danger',
                    $e->getMessage()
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

        try {
            $weather = $this->weatherService->getWeather(
                $destination->latitude,
                $destination->longitude
            );
        } catch (WeatherApiException $e) {
            $this->addFlash(
                'warning',
                $e->getMessage()
            );
            $weather = null;
        }
        return $this->render('search/result.html.twig', [
            'city' => $destination,
            'weather' => $weather,
        ]);
    }
}