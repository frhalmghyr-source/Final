<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if (currentUser() !== null) {
    redirect(homePathFor(currentUser()));
}

$email = '';
$error = null;

if (isPost()) {
    requireValidCsrf();
    $email = strtolower(trim(postString('email')));
    $loggedInUser = (new AuthController())->login($email, postString('password'));

    if ($loggedInUser !== null) {
        flash('success', 'Welcome, ' . $loggedInUser->name . '.');
        redirect(homePathFor($loggedInUser));
    }

    $error = 'Incorrect email or password.';
}

$pageTitle = 'Log in';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
    <h1>Log in</h1>
    <?php if ($error !== null): ?>
        <p class="alert alert-error" role="alert"><?= e($error) ?></p>
    <?php endif; ?>
    <form method="post">
        <?= csrfField() ?>
        <div class="field">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" value="<?= e($email) ?>" autocomplete="email" required>
        </div>
        <div class="field">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" autocomplete="current-password" required>
        </div>
        <button class="button" type="submit">Log in</button>
    </form>
    <p>New here? <a href="<?= e(url('register.php')) ?>">Create an account</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
