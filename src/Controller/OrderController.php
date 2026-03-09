<?php

namespace App\Controller;

use App\Entity\Order;
use App\Repository\OrderRepository;
use App\Service\CartService;
use App\Service\OrderService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Security\Csrf\CsrfToken;
use Symfony\Component\Security\Csrf\CsrfTokenManagerInterface;

#[Route('/commande', name: 'app_order_')]
#[IsGranted('ROLE_USER')]
class OrderController extends AbstractController
{
    public function __construct(
        private CartService $cartService,
        private OrderService $orderService,
        private OrderRepository $orderRepository,
    ) {}

    #[Route('/checkout', name: 'checkout')]
    public function checkout(): Response
    {
        if ($this->cartService->getCount() === 0) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart_index');
        }

        return $this->render('order/checkout.html.twig', [
            'items'    => $this->cartService->getFullCart(),
            'total'    => $this->cartService->getTotal(),
            'shipping' => $this->cartService->getShippingCost(),
            'user'     => $this->getUser(),
        ]);
    }

    #[Route('/place', name: 'place', methods: ['POST'])]
    public function placeOrder(Request $request, CsrfTokenManagerInterface $csrfTokenManager): Response
    {
        $token = $request->request->get('_token');
        if (!$csrfTokenManager->isTokenValid(new CsrfToken('order_place', $token ?? ''))) {
            $this->addFlash('error', 'Session expirée. Veuillez réessayer.');
            return $this->redirectToRoute('app_order_checkout');
        }

        if ($this->cartService->getCount() === 0) {
            $this->addFlash('warning', 'Votre panier est vide.');
            return $this->redirectToRoute('app_cart_index');
        }

        $shippingAddress = [
            'firstName'   => $request->request->get('firstName', $this->getUser()->getFirstName()),
            'lastName'    => $request->request->get('lastName', $this->getUser()->getLastName()),
            'address'     => $request->request->get('address', ''),
            'address2'    => $request->request->get('address2', ''),
            'city'        => $request->request->get('city', ''),
            'postalCode'  => $request->request->get('postalCode', ''),
            'country'     => $request->request->get('country', 'France'),
        ];

        $order = $this->orderService->createFromCart($this->getUser(), $shippingAddress);
        $this->orderService->markAsPaid($order, 'demo_' . uniqid());

        $this->addFlash('success', 'Commande ' . $order->getReference() . ' confirmée !');
        return $this->redirectToRoute('app_order_confirmation', ['id' => $order->getId()]);
    }

    #[Route('/confirmation/{id}', name: 'confirmation')]
    public function confirmation(Order $order): Response
    {
        if ($order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('order/confirmation.html.twig', ['order' => $order]);
    }

    #[Route('/mes-commandes', name: 'list')]
    public function list(): Response
    {
        return $this->render('order/list.html.twig', [
            'orders' => $this->orderRepository->findByUser($this->getUser()),
        ]);
    }

    #[Route('/mes-commandes/{id}', name: 'show')]
    public function show(Order $order): Response
    {
        if ($order->getUser() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }

        return $this->render('order/show.html.twig', ['order' => $order]);
    }
}
