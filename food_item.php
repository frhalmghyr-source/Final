<?php

declare(strict_types=1);

require __DIR__ . '/../includes/bootstrap.php';

requireRole(User::ROLE_ADMIN);
$food = null;

if (isset($_GET['id'])) {
    $food = FoodItem::findById(queryInt('id') ?? 0);

    if ($food === null) {
        flash('error', 'Food item not found.');
        redirect('admin/menu.php');
    }
}

$name = $food?->name ?? '';
$description = $food?->description ?? '';
$price = $food?->price ?? '';
$isAvailable = $food?->isAvailable ?? true;
$errors = [];

if (isPost()) {
    requireValidCsrf();
    $name = trim(postString('name'));
    $description = trim(postString('description'));
    $price = trim(postString('price'));
    $isAvailable = postString('is_available') === '1';
    $errors = (new MenuController())->saveItem($food, $name, $description, $price, $isAvailable);

    if ($errors === []) {
        flash('success', 'Food item saved.');
        redirect('admin/menu.php');
    }
}

$pageTitle = $food === null ? 'Add food item' : 'Edit food item';
require __DIR__ . '/../includes/header.php';
?>
<section class="panel form-panel">
    <h1><?= e($pageTitle) ?></h1>
    <form method="post">
        <?= csrfField() ?>
        <div class="field">
            <label for="name">Name</label>
            <input id="name" type="text" name="name" value="<?= e($name) ?>" maxlength="100" required>
            <?php if (isset($errors['name'])): ?><p class="field-error" role="alert"><?= e($errors['name']) ?></p><?php endif; ?>
        </div>
        <div class="field">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="3" maxlength="500" required><?= e($description) ?></textarea>
            <?php if (isset($errors['description'])): ?><p class="field-error" role="alert"><?= e($errors['description']) ?></p><?php endif; ?>
        </div>
        <div class="field">
            <label for="price">Price</label>
            <input id="price" type="text" inputmode="decimal" name="price" value="<?= e($price) ?>" required>
            <?php if (isset($errors['price'])): ?><p class="field-error" role="alert"><?= e($errors['price']) ?></p><?php endif; ?>
        </div>
        <label class="checkbox"><input type="checkbox" name="is_available" value="1"<?= $isAvailable ? ' checked' : '' ?>> Available on the menu</label>
        <button class="button" type="submit">Save item</button>
    </form>
    <p><a href="<?= e(url('admin/menu.php')) ?>">Back to the menu list</a></p>
</section>
<?php require __DIR__ . '/../includes/footer.php'; ?>
