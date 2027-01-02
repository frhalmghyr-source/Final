<?php

declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

requireRole(User::ROLE_ADMIN);

if (isPost()) {
    requireValidCsrf();
    $food = FoodItem::findById(postInt('food_id') ?? 0);

    if ($food === null) {
        flash('error', 'Food item not found.');
    } else {
        $activate = postString('action') === 'activate';
        $food->setAvailability($activate);
        flash('success', $food->name . ($activate ? ' is now available.' : ' is now hidden from the menu.'));
    }

    redirect('admin/menu.php');
}

$items = FoodItem::getAll();
$pageTitle = 'Manage menu';
require __DIR__ . '/../includes/header.php';
?>
<div class="title-row">
    <h1>Manage menu</h1>
    <a class="button" href="<?= e(url('admin/food_item.php')) ?>">Add food item</a>
</div>
<div class="panel">
    <table>
        <thead>
        <tr><th>Name</th><th class="number">Price</th><th>Availability</th><th></th><th></th></tr>
        </thead>
        <tbody>
        <?php foreach ($items as $item): ?>
            <tr>
                <td data-label="Name"><?= e($item->name) ?></td>
                <td data-label="Price" class="number"><?= e(money($item->price)) ?></td>
                <td data-label="Availability"><?= $item->isAvailable ? 'Available' : 'Hidden' ?></td>
                <td><a href="<?= e(url('admin/food_item.php?id=' . $item->foodId)) ?>" aria-label="Edit <?= e($item->name) ?>">Edit</a></td>
                <td>
                    <form method="post">
                        <?= csrfField() ?>
                        <input type="hidden" name="food_id" value="<?= e($item->foodId) ?>">
                        <button class="link-button" type="submit" name="action" value="<?= $item->isAvailable ? 'deactivate' : 'activate' ?>"><?= $item->isAvailable ? 'Deactivate' : 'Activate' ?></button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
