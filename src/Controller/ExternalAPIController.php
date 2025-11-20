<?php

namespace App\Controller;

use App\Form\ExternalAPIType;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\HttpClient\HttpClientInterface;

class ExternalAPIController extends AbstractController
{
    #[Route('/external', name: 'app_external_api')]
    public function external(Request $request, HttpClientInterface $httpClient): Response
    {
        $form = $this->createForm(ExternalAPIType::class);
        $form->handleRequest($request);

        $forecast = null;
        $error = null;

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();
            
            $latitude = str_replace(',', '.', $data['latitude']);
            $longitude = str_replace(',', '.', $data['longitude']);

            $apiUrl = sprintf('https://api.open-meteo.com/v1/forecast?latitude=%s&longitude=%s&daily=temperature_2m_max,temperature_2m_min,precipitation_sum&timezone=UTC',$latitude,$longitude); 

            try {
                $response = $httpClient->request('GET', $apiUrl);
                $forecast = $response->toArray();
            } catch (\Throwable $e) {
                $error = $e->getMessage();
            }
        }

        return $this->render('external_api/index.html.twig', [
            'form' => $form->createView(),
            'forecast' => $forecast,
            'error' => $error,
        ]);
    }
}
