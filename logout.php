<?php

declare(strict_types=1);

require __DIR__ . '/includes/bootstrap.php';

if (isPost()) {
    requireValidCsrf();
    (new AuthController())->logout();
    flash('success', 'You have been logged out.');
}

redirect('index.php');
