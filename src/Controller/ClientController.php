<?php

namespace App\Controller;

use App\Entity\Client;
use App\Form\ClientType;
use App\Repository\ClientRepository;
use App\Security\Voter\ClientVoter;
use Doctrine\DBAL\Exception\UniqueConstraintViolationException;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/clients')]
class ClientController extends AbstractController
{
    #[Route('', name: 'client_list', methods: ['GET'])]
    public function list(ClientRepository $clientRepository): Response
    {
        $this->denyAccessUnlessGranted(ClientVoter::LIST);

        $clients = $clientRepository->findAll();

        return $this->render('client/list.html.twig', [
            'clients' => $clients,
        ]);
    }

    #[Route('/new', name: 'client_create', methods: ['GET', 'POST'])]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(ClientVoter::CREATE);

        $client = new Client();
        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $client->setCreatedAt(new \DateTimeImmutable());
            $em->persist($client);
            
            try {
                $em->flush();
                $this->addFlash('success', 'Client créé avec succès!');
                return $this->redirectToRoute('client_list');
            } catch (UniqueConstraintViolationException $e) {
                $this->addFlash('error', 'Cet email existe déjà. Veuillez en utiliser un autre.');
            }
        }

        return $this->render('client/form.html.twig', [
            'form' => $form->createView(),
            'client' => $client,
            'title' => 'Ajouter un client',
        ]);
    }

    #[Route('/{id}/edit', name: 'client_edit', methods: ['GET', 'POST'])]
    public function edit(Client $client, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(ClientVoter::EDIT, $client);

        $form = $this->createForm(ClientType::class, $client);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $em->flush();
                $this->addFlash('success', 'Client modifié avec succès!');
                return $this->redirectToRoute('client_list');
            } catch (UniqueConstraintViolationException $e) {
                $this->addFlash('error', 'Cet email existe déjà. Veuillez en utiliser un autre.');
            }
        }

        return $this->render('client/form.html.twig', [
            'form' => $form->createView(),
            'client' => $client,
            'title' => 'Modifier le client',
        ]);
    }

    #[Route('/{id}', name: 'client_delete', methods: ['POST'])]
    public function delete(Client $client, Request $request, EntityManagerInterface $em): Response
    {
        $this->denyAccessUnlessGranted(ClientVoter::DELETE, $client);

        if ($this->isCsrfTokenValid('delete' . $client->getId(), $request->request->get('_token'))) {
            $em->remove($client);
            $em->flush();

            $this->addFlash('success', 'Client supprimé avec succès!');
        }

        return $this->redirectToRoute('client_list');
    }
}
