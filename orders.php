<?php

declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

requireRole(User::ROLE_STAFF, User::ROLE_ADMIN);

$status = $_GET['status'] ?? null;
$status = in_array($status, Order::ALL_STATUSES, true) ? $status : null;
$orders = Order::getAll($status);
$pageTitle = 'Manage orders';
require __DIR__ . '/../includes/header.php';
?>
<h1>Customer orders</h1>
<nav class="filters" aria-label="Filter by status">
    <a href="<?= e(url('staff/orders.php')) ?>"<?= $status === null ? ' aria-current="true"' : '' ?>>All</a>
    <?php foreach (Order::ALL_STATUSES as $option): ?>
        <a href="<?= e(url('staff/orders.php?status=' . $option)) ?>"<?= $status === $option ? ' aria-current="true"' : '' ?>><?= e($option) ?></a>
    <?php endforeach; ?>
</nav>
<div class="panel">
    <?php if ($orders === []): ?>
        <p>No orders to show.</p>
    <?php else: ?>
        <table>
            <thead>
            <tr><th>Order</th><th>Customer</th><th>Date</th><th class="number">Total</th><th>Status</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($orders as $order): ?>
                <tr>
                    <td data-label="Order">#<?= e($order->orderId) ?></td>
                    <td data-label="Customer"><?= e($order->customerName) ?></td>
                    <td data-label="Date"><?= e(formatDate($order->orderDate)) ?></td>
                    <td data-label="Total" class="number"><?= e(money($order->total)) ?></td>
                    <td data-label="Status"><?= statusBadge($order->status()) ?></td>
                    <td><a href="<?= e(url('staff/order.php?id=' . $order->orderId)) ?>">Open order</a></td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
