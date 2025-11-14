<?php

namespace App\Controller;

use App\Entity\Product;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Session\SessionInterface;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/shop', name: 'shop_')]
class ShopController extends AbstractController
{
    #[Route('/', name: 'index')]
    public function index(ProductRepository $productRepository): Response
    {
        // Liste des produits que le client va voir
        return $this->render('shop/index.html.twig', [
            'products' => $productRepository->findAll(),
        ]);
    }

    #[Route('/add/{id}', name: 'add_to_cart')]
    public function addToCart(Product $product, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);

        $id = $product->getId();

        // Ajouter ou incrémenter
        if (!isset($cart[$id])) {
            $cart[$id] = 1;
        } else {
            $cart[$id]++;
        }

        $session->set('cart', $cart);

        $this->addFlash('success', 'Produit ajouté au panier !');

        return $this->redirectToRoute('shop_index');
    }

    #[Route('/cart', name: 'cart')]
    public function cart(SessionInterface $session, ProductRepository $productRepository): Response
    {
        $cart = $session->get('cart', []);
        $cartDetails = [];
        $total = 0;

        foreach ($cart as $id => $qty) {
            $product = $productRepository->find($id);
            if ($product) {
                $cartDetails[] = [
                    'product' => $product,
                    'qty' => $qty,
                    'subtotal' => $product->getPrice() * $qty,
                ];
                $total += $product->getPrice() * $qty;
            }
        }

        return $this->render('shop/cart.html.twig', [
            'cart' => $cartDetails,
            'total' => $total,
        ]);
    }

    #[Route('/cart/remove/{id}', name: 'remove_from_cart')]
    public function remove(Request $request, int $id, SessionInterface $session): Response
    {
        $cart = $session->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
        }

        $session->set('cart', $cart);

        return $this->redirectToRoute('shop_cart');
    }
}
