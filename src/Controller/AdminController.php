<?php
namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

// src/Controller/AdminController.php
#[Route('/admin', name: 'admin_')]
class AdminController extends AbstractController
{
      #[Route('/dashboard', name: 'dashboard')]
    public function index(): Response
    {
        // Page d'accueil admin
        return $this->render('admin/dashboard.html.twig', [
            'controller_name' => 'AdminController',
        ]);
    }
}
