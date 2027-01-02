<?php

$user = currentUser();
$isCustomer = $user !== null && $user->role === User::ROLE_CUSTOMER;
$isAdmin = $user !== null && $user->role === User::ROLE_ADMIN;
$isStaff = $user !== null && !$isCustomer;
$cartCount = $isCustomer ? Cart::forUser($user)->countItems() : 0;
$currentPath = substr($_SERVER['SCRIPT_NAME'], strlen(url()));

$links = ['index.php' => 'Menu'];

if ($isCustomer) {
    $links['cart.php'] = "Cart ($cartCount)";
    $links['my_orders.php'] = 'My orders';
}

if ($isStaff) {
    $links['staff/orders.php'] = 'Manage orders';
}

if ($isAdmin) {
    $links['admin/menu.php'] = 'Manage menu';
}

if ($user === null) {
    $links['login.php'] = 'Log in';
    $links['register.php'] = 'Register';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($pageTitle) ?> | Food Ordering System</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<header class="site-header">
    <div class="container header-inner">
        <a class="brand" href="<?= e(url('index.php')) ?>">Food Ordering System</a>
        <nav class="site-nav" aria-label="Main">
            <?php foreach ($links as $path => $label): ?>
                <a href="<?= e(url($path)) ?>"<?= $path === $currentPath ? ' aria-current="page"' : '' ?>><?= e($label) ?></a>
            <?php endforeach; ?>
            <?php if ($user !== null): ?>
                <form class="logout" method="post" action="<?= e(url('logout.php')) ?>">
                    <?= csrfField() ?>
                    <span><?= e($user->name) ?></span>
                    <button class="link-button" type="submit">Log out</button>
                </form>
            <?php endif; ?>
        </nav>
    </div>
</header>
<main class="container">
    <?php foreach (takeFlashes() as $flash): ?>
        <p class="alert alert-<?= e($flash['type']) ?>" role="status"><?= e($flash['message']) ?></p>
    <?php endforeach; ?>
