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
        // Redirige les admins vers la gestion des utilisateurs
        if (in_array('ROLE_ADMIN', $this->getUser()->getRoles())) {
            return $this->redirectToRoute('user_list');
        }

        // Autres users voient un dashboard simple
        return $this->render('home/index.html.twig', [
            'user' => $this->getUser(),
        ]);
    }
}