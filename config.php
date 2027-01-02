<?php

declare(strict_types=1);

$settings = [
    'db_host' => '127.0.0.1',
    'db_port' => 3306,
    'db_name' => 'food_ordering',
    'db_user' => 'root',
    'db_password' => '',
    'currency' => '$',
    'timezone' => 'Asia/Gaza',
];

$localFile = __DIR__ . '/local.php';

if (is_file($localFile)) {
    $settings = array_merge($settings, require $localFile);
}

return $settings;
