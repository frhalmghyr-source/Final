<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if (currentUser() !== null) {
    redirect(homePathFor(currentUser()));
}

$name = '';
$email = '';
$errors = [];

if (isPost()) {
    requireValidCsrf();
    $name = trim(postString('name'));
    $email = strtolower(trim(postString('email')));
    $errors = (new AuthController())->register($name, $email, postString('password'), postString('password_confirmation'));

    if ($errors === []) {
        flash('success', 'Your account was created. You can log in now.');
        redirect('login.php');
    }
}

$fields = [
    'name' => ['Name', 'text', $name, 'name'],
    'email' => ['Email', 'email', $email, 'email'],
    'password' => ['Password (at least 8 characters)', 'password', '', 'new-password'],
    'password_confirmation' => ['Confirm password', 'password', '', 'new-password'],
];
$pageTitle = 'Register';
require __DIR__ . '/includes/header.php';
?>
<section class="panel form-panel">
    <h1>Create an account</h1>
    <form method="post">
        <?= csrfField() ?>
        <?php foreach ($fields as $field => [$label, $type, $value, $autocomplete]): ?>
            <div class="field">
                <label for="<?= e($field) ?>"><?= e($label) ?></label>
                <input id="<?= e($field) ?>" type="<?= e($type) ?>" name="<?= e($field) ?>" value="<?= e($value) ?>" autocomplete="<?= e($autocomplete) ?>" required>
                <?php if (isset($errors[$field])): ?>
                    <p class="field-error" role="alert"><?= e($errors[$field]) ?></p>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
        <button class="button" type="submit">Register</button>
    </form>
    <p>Already registered? <a href="<?= e(url('login.php')) ?>">Log in</a></p>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
