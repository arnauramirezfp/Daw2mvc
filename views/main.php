<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Claudeats</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="/assets/css/style.css">
    <link rel="shortcut icon" href="/assets/img/logo.webp" type="image/x-icon">
</head>

<body class="d-flex flex-column min-vh-100">
    <?php include_once 'header.php'; ?>

    <?php // Las vistas a pantalla completa (home) ponen $fullWidth = true ?>
    <main class="flex-grow-1 <?= empty($fullWidth) ? 'container py-4' : '' ?>">
        <?php include_once $view; ?>
    </main>

    <?php include_once 'footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>