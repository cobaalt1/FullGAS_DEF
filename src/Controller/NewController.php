<?php

namespace App\Controller;

use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Cars;
use App\Form\CarsType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class NewController extends AbstractController
{
    #[Route('/garage/new', name: 'app_new')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        $cars = new Cars();
        $form = $this->createForm(CarsType::class, $cars);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($cars);
            $entityManager->flush();

            return $this->redirectToRoute('app_garage');
        }

        return $this->render('new/index.html.twig', [
            'controller_name' => 'NewController',
            'form' => $form->createView(),
        ]);
    }
}
