<?php

namespace App\Controller;

use App\Entity\Category;
use App\Entity\Product;
use App\Entity\Customer;
use App\Entity\Order;
use App\Entity\OrderDetail;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

class DevController extends AbstractController
{
    #[Route('/testdata', name: 'app_test_data')]
    public function createTestData(EntityManagerInterface $em): Response
    {
        // --- 1. Catégories ---
        $cat1 = new Category();
        $cat1->setName("Smartphones");
        $cat2 = new Category();
        $cat2->setName("Ordinateurs");
        $em->persist($cat1);
        $em->persist($cat2);

        // --- 2. Produits ---
        $p1 = (new Product())->setName("iPhone 15")->setPrice(1200)->setStock(10)->setCategory($cat1);
        $p2 = (new Product())->setName("Samsung Galaxy S24")->setPrice(1000)->setStock(15)->setCategory($cat1);
        $p3 = (new Product())->setName("Dell XPS 15")->setPrice(1800)->setStock(5)->setCategory($cat2);
        $p4 = (new Product())->setName("MacBook Pro 14")->setPrice(2200)->setStock(7)->setCategory($cat2);
        $em->persist($p1);
        $em->persist($p2);
        $em->persist($p3);
        $em->persist($p4);

        // --- 3. Clients ---
        $c1 = (new Customer())->setName("Nader Belhadj")->setEmail("nader@example.com")->setPhone("21234567");
        $c2 = (new Customer())->setName("Ikram M")->setEmail("ikram@example.com")->setPhone("21654321");
        $em->persist($c1);
        $em->persist($c2);

        // --- 4. Une commande de test ---
        $order = new Order();
        $order->setCustomer($c2);

        $d1 = (new OrderDetail())->setProduct($p1)->setQuantity(1)->setPrice($p1->getPrice());
        $d2 = (new OrderDetail())->setProduct($p3)->setQuantity(2)->setPrice($p3->getPrice());

        $order->addOrderDetail($d1);
        $order->addOrderDetail($d2);

        $em->persist($order);
        $em->persist($d1);
        $em->persist($d2);

        $em->flush();

        return new Response("✅ Données de test insérées avec succès !");
    }
}
