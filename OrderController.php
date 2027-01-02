<?php

declare(strict_types=1);

final class OrderController
{
    public function placeOrder(Cart $cart, string $confirmedTotal): array
    {
        if ($cart->removedNames() !== []) {
            return ['error' => 'Some items are no longer available. Please review your cart and confirm again.'];
        }

        if ($cart->isEmpty()) {
            return ['error' => 'Your cart is empty. Add items before placing an order.'];
        }

        if ($confirmedTotal !== $cart->calculateTotal()) {
            return ['error' => 'Your cart has changed. Please review the new total and confirm again.'];
        }

        $orderId = Order::create($cart);
        $cart->clear();

        return ['order_id' => $orderId];
    }

    public function updateStatus(?int $orderId, string $status): ?string
    {
        $order = $orderId === null ? null : Order::findById($orderId);

        if ($order === null) {
            return 'Order not found.';
        }

        if (!in_array($status, Order::UPDATE_STATUSES, true)) {
            return 'Invalid status. The previous status was kept.';
        }

        $order->updateStatus($status);

        return null;
    }
}
