<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$customer = requireRole(User::ROLE_CUSTOMER);

if (!isPost()) {
    redirect('cart.php');
}

requireValidCsrf();
$result = (new OrderController())->placeOrder(Cart::forUser($customer), postString('total'));

if (isset($result['error'])) {
    flash('error', $result['error']);
    redirect('cart.php');
}

flash('success', 'Thank you. Your order was placed successfully.');
redirect('order.php?id=' . $result['order_id']);
