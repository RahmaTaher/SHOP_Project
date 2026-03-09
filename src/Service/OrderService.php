<?php

namespace App\Service;

use App\Entity\Order;
use App\Entity\OrderItem;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;

class OrderService
{
    public function __construct(
        private EntityManagerInterface $em,
        private CartService $cartService,
        private MailerInterface $mailer,
    ) {}

    public function createFromCart(User $user, array $shippingAddress): Order
    {
        $order = new Order();
        $order->setUser($user);
        $order->setShippingAddress($shippingAddress);
        $order->setShippingCost((string) $this->cartService->getShippingCost());

        foreach ($this->cartService->getFullCart() as $cartItem) {
            $item = new OrderItem();
            $item->setOrder($order);
            $item->setProduct($cartItem['product']);
            $item->setVariant($cartItem['variant']);
            $item->setQuantity($cartItem['quantity']);
            $item->setUnitPrice($cartItem['product']->getCurrentPrice());
            $item->setProductName($cartItem['product']->getName());
            $order->getItems()->add($item);
        }

        $total = $this->cartService->getTotal() + (float) $order->getShippingCost();
        $order->setTotalPrice((string) $total);

        $this->em->persist($order);
        $this->em->flush();

        return $order;
    }

    public function markAsPaid(Order $order, string $paymentIntentId): void
    {
        $order->setStatus(Order::STATUS_PAID);
        $order->setStripePaymentIntentId($paymentIntentId);
        $order->setPaidAt(new \DateTimeImmutable());

        // Decrease stock
        foreach ($order->getItems() as $item) {
            if ($item->getVariant()) {
                $variant = $item->getVariant();
                $variant->setStock(max(0, $variant->getStock() - $item->getQuantity()));
            }
        }

        $this->em->flush();
        $this->cartService->clear();
        $this->sendConfirmationEmail($order);
    }

    private function sendConfirmationEmail(Order $order): void
    {
        $email = (new Email())
            ->from('noreply@fashionshop.fr')
            ->to($order->getUser()->getEmail())
            ->subject('Confirmation de votre commande ' . $order->getReference())
            ->html('<p>Merci pour votre commande <strong>' . $order->getReference() . '</strong>!</p>');

        try {
            $this->mailer->send($email);
        } catch (\Exception $e) {
            // Log error silently
        }
    }
}
