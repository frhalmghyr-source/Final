<?php

declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

requireRole(User::ROLE_STAFF, User::ROLE_ADMIN);
$orderId = queryInt('id') ?? 0;

if (isPost()) {
    requireValidCsrf();
    $error = (new OrderController())->updateStatus($orderId, postString('status'));
    flash($error === null ? 'success' : 'error', $error ?? 'Order status updated.');
    redirect('staff/order.php?id=' . $orderId);
}

$order = Order::findById($orderId);

if ($order === null) {
    flash('error', 'Order not found.');
    redirect('staff/orders.php');
}

$pageTitle = 'Order #' . $order->orderId;
require __DIR__ . '/../includes/header.php';
?>
<div class="title-row">
    <h1>Order #<?= e($order->orderId) ?></h1>
    <?= statusBadge($order->status()) ?>
</div>
<div class="panel">
    <p><?= e($order->customerName) ?> (<?= e($order->customerEmail) ?>)<br>Placed on <?= e(formatDate($order->orderDate)) ?></p>
    <?php require __DIR__ . '/../includes/order_details.php'; ?>
</div>
<form class="panel status-form" method="post">
    <?= csrfField() ?>
    <label for="status">New status</label>
    <select id="status" name="status" required>
        <?php foreach (Order::UPDATE_STATUSES as $option): ?>
            <option<?= $option === $order->status() ? ' selected' : '' ?>><?= e($option) ?></option>
        <?php endforeach; ?>
    </select>
    <button class="button" type="submit">Save status</button>
</form>
<p><a href="<?= e(url('staff/orders.php')) ?>">All customer orders</a></p>
<?php require __DIR__ . '/../includes/footer.php'; ?>
