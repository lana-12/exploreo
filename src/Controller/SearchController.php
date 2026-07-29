<?php

namespace App\Controller;

use App\Exception\GeoLocationApiException;
use App\Exception\OverpassApiException;
use App\Exception\WeatherApiException;
use App\Form\SearchType;
use App\Service\GeoLocationService;
use App\Service\PointOfInterestService;
use App\Service\WeatherService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/explore')]
final class SearchController extends AbstractController
{
    public function __construct(
        private readonly GeoLocationService $geoLocationService,
        private readonly WeatherService $weatherService,
        private readonly PointOfInterestService $pointOfInterestService,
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
                $cities = $this->geoLocationService->search($destination);
            } catch (GeoLocationApiException $e) {
                $this->addFlash(
                    'danger',
                    $e->getMessage()
                );
                return $this->redirectToRoute('app_home');
            }

            if (empty($cities)) {
                $this->addFlash(
                    'warning',
                    'Aucune destination trouvée.'
                );
                return $this->redirectToRoute('app_home');
            }

            if (count($cities) === 1) {
                return $this->redirectToRoute(
                    'app_explore_destination',
                    [
                        'name' => $cities[0]->name,
                        'displayName' => $cities[0]->displayName,
                        'country' => $cities[0]->country,
                        'state' => $cities[0]->state,
                        'postcode' => $cities[0]->postcode,
                        'lat' => $cities[0]->latitude,
                        'lon' => $cities[0]->longitude,
                    ]
                );
            }
           return $this->render(
                'search/select_city.html.twig',
                [
                    'cities' => $cities,
                ]
            );
        }
        return $this->redirectToRoute('app_home');
    }


    #[Route('/destination', name: 'app_explore_destination')]
    public function destination(Request $request): Response
    {
        $latitude = $request->query->get('lat');
        $longitude = $request->query->get('lon');

        if ($latitude === null || $longitude === null) {
            $this->addFlash(
                'warning',
                'Destination invalide.'
            );
            return $this->redirectToRoute('app_home');
        }

        $destination = $this->geoLocationService->createCityDTO([
            'name' => $request->query->get('name') ?? 'Destination inconnue',
            'displayName' => $request->query->get('displayName') ?? '',
            'country' => $request->query->get('country') ?? 'Pays inconnu',
            'state' => $request->query->get('state'),
            'postcode' => $request->query->get('postcode'),
            'latitude' => (float) $latitude,
            'longitude' => (float) $longitude,
        ]);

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
        // try {
        //     $pointsOfInterest = $this->pointOfInterestService->getDiscoveryCategories(
        //         $destination->latitude,
        //         $destination->longitude
        //     );
        // } catch (OverpassApiException $e) {
        //     $this->addFlash(
        //         'info',
        //         $e->getMessage()
        //     );

        //     $pointsOfInterest = [];
        // }
        // dump($pointsOfInterest);
        // dump($destination);
        // die;
        return $this->render('search/result.html.twig', [
            'city' => $destination,
            'weather' => $weather,
            // 'pointsOfInterest' => $pointsOfInterest,
        ]);
    }



}