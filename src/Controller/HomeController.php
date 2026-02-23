<?php

namespace App\Controller;

use App\Entity\Event;
use App\Entity\Venue;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $venues = $entityManager->getRepository(Venue::class)->findAll();
        $events = $entityManager->getRepository(Event::class)->findAll();

        return $this->render('home/index.html.twig', [
            'venues' => $venues,
            'events' => $events,
        ]);
    }
}
