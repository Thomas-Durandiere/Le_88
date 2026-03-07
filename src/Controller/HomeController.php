<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Service\Meteo;
use Symfony\Contracts\HttpClient\HttpClientInterface;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_accueil')]
    public function index(): Response
    {
        return $this->render('accueil.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/mentionsLegales', name: 'app_mentions')]
    public function mentions(): Response
    {
        return $this->render('mentionsLegales.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/cgu', name: 'app_cgu')]
    public function cgu(): Response
    {
        return $this->render('CGU.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/prestations', name: 'app_prestations')]
    public function prestations(): Response
    {
        return $this->render('prestations.html.twig', [
            'controller_name' => 'HomeController',
        ]);
    }

    #[Route('/infos', name: 'app_infos')]
    public function infos(Request $request, Meteo $meteo, HttpClientInterface $client): Response
    {
        try {
            $weather = $meteo->getWeather('Nieul-sur-Mer');
            // $weather = $client->request(
            // 'GET',
            // 'https://www.prevision-meteo.ch/services/json/Nieul-sur-Mer');
            // var_dump($weather);
            // die("stop");
        } catch (\Throwable $e) {}

        return $this->render('infos.html.twig', [
            'weather' => $weather,
        ]);
    }
}
