<?php

namespace App\Controller;

use App\Service\CartService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/panier', name: 'app_cart_')]
class CartController extends AbstractController
{
    public function __construct(private CartService $cartService) {}

    #[Route('/count', name: 'count', methods: ['GET'])]
    public function count(): JsonResponse
    {
        return $this->json(['count' => $this->cartService->getCount()]);
    }

    #[Route('', name: 'index')]
    public function index(): Response
    {
        return $this->render('cart/index.html.twig', [
            'items'    => $this->cartService->getFullCart(),
            'total'    => $this->cartService->getTotal(),
            'shipping' => $this->cartService->getShippingCost(),
        ]);
    }

    #[Route('/ajouter', name: 'add', methods: ['POST'])]
    public function add(Request $request): JsonResponse
    {
        $productId = $request->request->getInt('productId');
        $variantId = $request->request->getInt('variantId');
        $quantity  = $request->request->getInt('quantity', 1);

        $this->cartService->add($productId, $variantId, $quantity);

        return $this->json([
            'success' => true,
            'count'   => $this->cartService->getCount(),
            'message' => 'Produit ajouté au panier',
        ]);
    }

    #[Route('/supprimer/{key}', name: 'remove', methods: ['POST'])]
    public function remove(string $key): JsonResponse
    {
        $this->cartService->remove($key);

        return $this->json([
            'success' => true,
            'count'   => $this->cartService->getCount(),
            'total'   => $this->cartService->getTotal(),
        ]);
    }

    #[Route('/mettre-a-jour', name: 'update', methods: ['POST'])]
    public function update(Request $request): JsonResponse
    {
        $key      = $request->request->get('key');
        $quantity = $request->request->getInt('quantity');

        $this->cartService->updateQuantity($key, $quantity);

        return $this->json([
            'success' => true,
            'count'   => $this->cartService->getCount(),
            'total'   => $this->cartService->getTotal(),
            'shipping'=> $this->cartService->getShippingCost(),
        ]);
    }
}
