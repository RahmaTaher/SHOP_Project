<?php

namespace App\Service;

use App\Entity\Product;
use App\Entity\ProductVariant;
use App\Repository\ProductRepository;
use App\Repository\ProductVariantRepository;
use Symfony\Component\HttpFoundation\RequestStack;

class CartService
{
    public function __construct(
        private RequestStack $requestStack,
        private ProductRepository $productRepository,
    ) {}

    private function getSession()
    {
        return $this->requestStack->getSession();
    }

    public function getCart(): array
    {
        return $this->getSession()->get('cart', []);
    }

    public function add(int $productId, int $variantId, int $quantity = 1): void
    {
        $cart = $this->getCart();
        $key = $productId . '_' . $variantId;

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'productId' => $productId,
                'variantId' => $variantId,
                'quantity'  => $quantity,
            ];
        }

        $this->getSession()->set('cart', $cart);
    }

    public function remove(string $key): void
    {
        $cart = $this->getCart();
        unset($cart[$key]);
        $this->getSession()->set('cart', $cart);
    }

    public function updateQuantity(string $key, int $quantity): void
    {
        $cart = $this->getCart();
        if (isset($cart[$key])) {
            if ($quantity <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $quantity;
            }
        }
        $this->getSession()->set('cart', $cart);
    }

    public function clear(): void
    {
        $this->getSession()->remove('cart');
    }

    public function getFullCart(): array
    {
        $cart = $this->getCart();
        $items = [];

        foreach ($cart as $key => $item) {
            $product = $this->productRepository->find($item['productId']);
            if (!$product) continue;

            $variant = null;
            foreach ($product->getVariants() as $v) {
                if ($v->getId() === $item['variantId']) {
                    $variant = $v;
                    break;
                }
            }

            $items[] = [
                'key'      => $key,
                'product'  => $product,
                'variant'  => $variant,
                'quantity' => $item['quantity'],
                'subtotal' => (float) $product->getCurrentPrice() * $item['quantity'],
            ];
        }

        return $items;
    }

    public function getTotal(): float
    {
        $total = 0;
        foreach ($this->getFullCart() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    public function getCount(): int
    {
        return array_sum(array_column($this->getCart(), 'quantity'));
    }

    public function getShippingCost(): float
    {
        $total = $this->getTotal();
        return $total >= 80 ? 0.0 : 5.99;
    }
}
