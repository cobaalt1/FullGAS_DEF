<?php

namespace App\Controller;

use App\Repository\CarsRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class CarsShowController extends AbstractController
{
    #[Route('/garage/vehicule/{id}', name: 'app_vehicle_show', requirements: ['id' => '\d+'])]
    public function show(int $id, CarsRepository $carsRepository): Response
    {
        /**
         * Récupère le véhicule à partir de son identifiant.
         * Si le véhicule n'existe pas, une exception est levée.
         */
        $car = $carsRepository->find($id);

        if (!$car) {
            throw $this->createNotFoundException('Véhicule introuvable.');
        }

        return $this->render('cars_show/index.html.twig', [
            'car' => $car,
        ]);
    }
}
