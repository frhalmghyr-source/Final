<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$customer = requireRole(User::ROLE_CUSTOMER);
$cart = Cart::forUser($customer);

if (isPost()) {
    requireValidCsrf();
    $foodId = postInt('food_id') ?? 0;
    $quantity = postInt('quantity');

    if (postString('action') === 'remove') {
        $cart->removeItem($foodId);
        flash('success', 'Item removed from your cart.');
    } elseif (CartItem::isValidQuantity($quantity)) {
        $cart->updateQuantity($foodId, $quantity);
        flash('success', 'Quantity updated.');
    } else {
        flash('error', 'Quantity must be between 1 and ' . CartItem::MAX_QUANTITY . '.');
    }

    redirect('cart.php');
}

if ($cart->removedNames() !== []) {
    flash('error', 'No longer available and removed from your cart: ' . implode(', ', $cart->removedNames()) . '.');
    $cart->forgetRemovedItems();
}

$pageTitle = 'Cart';
require __DIR__ . '/includes/header.php';
?>
<h1>Your cart</h1>
<?php if ($cart->isEmpty()): ?>
    <section class="panel">
        <p>Your cart is empty.</p>
        <a class="button" href="<?= e(url('index.php')) ?>">Browse the menu</a>
    </section>
<?php else: ?>
    <div class="panel">
        <table>
            <thead>
            <tr><th>Item</th><th class="number">Unit price</th><th>Quantity</th><th class="number">Subtotal</th><th></th></tr>
            </thead>
            <tbody>
            <?php foreach ($cart->items() as $item): ?>
                <tr>
                    <td data-label="Item"><?= e($item->name) ?></td>
                    <td data-label="Unit price" class="number"><?= e(money($item->unitPrice)) ?></td>
                    <td data-label="Quantity">
                        <form class="inline-form" method="post">
                            <?= csrfField() ?>
                            <input type="hidden" name="food_id" value="<?= e($item->foodId) ?>">
                            <input class="quantity" type="number" name="quantity" value="<?= e($item->quantity()) ?>" min="1" max="<?= CartItem::MAX_QUANTITY ?>" aria-label="Quantity of <?= e($item->name) ?>" required>
                            <button class="button button-secondary" type="submit" name="action" value="update">Update</button>
                        </form>
                    </td>
                    <td data-label="Subtotal" class="number"><?= e(money($item->getSubtotal())) ?></td>
                    <td>
                        <form method="post">
                            <?= csrfField() ?>
                            <input type="hidden" name="food_id" value="<?= e($item->foodId) ?>">
                            <button class="link-button danger" type="submit" name="action" value="remove" aria-label="Remove <?= e($item->name) ?>">Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <div class="total-row">
            <span>Total</span>
            <strong><?= e(money($cart->calculateTotal())) ?></strong>
        </div>
        <form class="confirm-form" method="post" action="<?= e(url('place_order.php')) ?>">
            <?= csrfField() ?>
            <input type="hidden" name="total" value="<?= e($cart->calculateTotal()) ?>">
            <a href="<?= e(url('index.php')) ?>">Add more items</a>
            <button class="button" type="submit">Confirm order</button>
        </form>
    </div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
