<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

$controller = new MenuController();

if (isPost()) {
    requireValidCsrf();
    $customer = requireRole(User::ROLE_CUSTOMER);
    $error = $controller->addToCart(Cart::forUser($customer), postInt('food_id'), postInt('quantity'));
    flash($error === null ? 'success' : 'error', $error ?? 'Item added to your cart.');
    redirect('index.php');
}

$items = $controller->availableItems();
$viewer = currentUser();
$pageTitle = 'Menu';
require __DIR__ . '/includes/header.php';
?>
<h1>Menu</h1>
<?php if ($viewer === null): ?>
    <p class="lead"><a href="<?= e(url('login.php')) ?>">Log in</a> or <a href="<?= e(url('register.php')) ?>">create an account</a> to place an order.</p>
<?php endif; ?>
<?php if ($items === []): ?>
    <p class="panel">No food items are available right now.</p>
<?php endif; ?>
<div class="menu-grid">
    <?php foreach ($items as $item): ?>
        <article class="menu-item">
            <div class="menu-item-title">
                <h2><?= e($item->name) ?></h2>
                <strong class="price"><?= e(money($item->price)) ?></strong>
            </div>
            <p><?= e($item->description) ?></p>
            <?php if ($viewer !== null && $viewer->role === User::ROLE_CUSTOMER): ?>
                <form class="add-form" method="post">
                    <?= csrfField() ?>
                    <input type="hidden" name="food_id" value="<?= e($item->foodId) ?>">
                    <label for="quantity-<?= e($item->foodId) ?>">Quantity</label>
                    <input class="quantity" id="quantity-<?= e($item->foodId) ?>" type="number" name="quantity" value="1" min="1" max="<?= CartItem::MAX_QUANTITY ?>" required>
                    <button class="button" type="submit">Add to cart</button>
                </form>
            <?php endif; ?>
        </article>
    <?php endforeach; ?>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
