<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title) ?> | Food Ordering System</title>
    <link rel="stylesheet" href="<?= e(url('assets/css/style.css')) ?>">
</head>
<body>
<main class="container narrow">
    <section class="panel">
        <h1><?= e($title) ?></h1>
        <p><?= e($message) ?></p>
        <a class="button" href="<?= e(url('index.php')) ?>">Back to the menu</a>
    </section>
</main>
</body>
</html>
