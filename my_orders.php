<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$customer = requireRole(User::ROLE_CUSTOMER);
$orders = Order::getByCustomer($customer->userId);
$pageTitle = 'My orders';
require __DIR__ . '/includes/header.php';
?>
<h1>My orders</h1>
<?php if ($orders === []): ?>
    <section class="panel">
        <p>You have not placed any orders yet.</p>
        <a class="button" href="<?= e(url('index.php')) ?>">Browse the menu</a>
    </section>
<?php else: ?>
    <div class="panel">
        <table>
            <thead>
            <tr><th>Order</th><th>Date</th><th class="number">Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td data-label="Order">#<?= e($order->orderId) ?></td>
                    <td data-label="Date"><?= e(formatDate($order->orderDate)) ?></td>
                    <td data-label="Total" class="number"><?= e(money($order->total)) ?></td>
                    <td data-label="Status"><?= statusBadge($order->status()) ?></td>
                    <td><a href="<?= e(url('order.php?id=' . $order->orderId)) ?>">View details</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
