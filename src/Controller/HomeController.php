<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

class HomeController extends AbstractController
{
    #[Route('/', name: 'home')]
    #[IsGranted('ROLE_USER')]
    public function index(): Response
    {
        // Tous les utilisateurs voient la page d'accueil personnalisée
        return $this->render('home/index.html.twig', [
            'user' => $this->getUser(),
        ]);
    }
}