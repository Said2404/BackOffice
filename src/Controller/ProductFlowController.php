<?php

namespace App\Controller;

use App\Entity\Product;
use App\Form\Product\ProductFlowType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Flow\FormFlowInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[Route('/admin/products')]
#[IsGranted('ROLE_ADMIN')]
class ProductFlowController extends AbstractController
{
    #[Route('/create', name: 'product_form_flow')]
    public function __invoke(Request $request, EntityManagerInterface $em): Response
    {
        /** @var FormFlowInterface $flow */
        $flow = $this->createForm(ProductFlowType::class, new Product())
            ->handleRequest($request);

        if ($flow->isSubmitted() && $flow->isValid() && $flow->isFinished()) {
            $product = $flow->getData();
            $product->setCreatedAt(new \DateTimeImmutable());
            $product->setUpdatedAt(new \DateTimeImmutable());
            
            $em->persist($product);
            $em->flush();

            $this->addFlash('success', 'Produit créé avec succès!');
            return $this->redirectToRoute('product_list');
        }

        return $this->render('product_flow/basic.html.twig', [
            'form' => $flow->getStepForm(),
        ]);
    }
}

