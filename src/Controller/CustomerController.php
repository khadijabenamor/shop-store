<?php

namespace App\Controller;

use App\Entity\User;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/admin/customers', name: 'admin_customer_')]
class CustomerController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(UserRepository $userRepository): Response
    {
        $customers = $userRepository->findAll();

        return $this->render('customer/index.html.twig', [
            'customers' => $customers,
        ]);
    }

    #[Route('/new', name: 'new')]
    public function new(): Response
    {
        // Ici tu peux ajouter la logique pour créer un nouveau client si nécessaire
        return $this->redirectToRoute('admin_customer_index');
    }

    #[Route('/{id}', name: 'show')]
    public function show(User $customer): Response
    {
        return $this->render('customer/show.html.twig', [
            'customer' => $customer,
        ]);
    }

    #[Route('/{id}/edit', name: 'edit', methods: ['GET','POST'])]
    public function edit(Request $request, User $customer, EntityManagerInterface $em): Response
    {
        // Formulaire pour modifier uniquement l'email
        $form = $this->createFormBuilder($customer)
            ->add('email', EmailType::class, [
                'label' => 'Email du client',
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush(); // Sauvegarde les modifications
            $this->addFlash('success', 'Email mis à jour avec succès !');

            return $this->redirectToRoute('admin_customer_index');
        }

        return $this->render('customer/edit.html.twig', [
            'customer' => $customer,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}', name: 'delete', methods: ['POST'])]
    public function delete(Request $request, User $customer, EntityManagerInterface $em): Response
    {
        if ($this->isCsrfTokenValid('delete'.$customer->getId(), $request->request->get('_token'))) {
            $em->remove($customer);
            $em->flush();
            $this->addFlash('success', 'Client supprimé avec succès !');
        }

        return $this->redirectToRoute('admin_customer_index');
    }
}
