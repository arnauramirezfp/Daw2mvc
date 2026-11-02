<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daw2mvc — Productos</title>
    <style>
        body { background-color: #141413; color: #FAF9F5 ; font-family: 'Anthropic Sans', sans-serif;; margin: 2rem; line-height: 1.5; }
        table { border-collapse: collapse; width: 100%; max-width: 640px; }
        th, td { border: 1px solid #ccc; padding: 0.5rem 0.75rem; text-align: left; }
        a { text-decoration: none;color: #FAF9F5;  margin-right: 0.75rem; }
        form { display: flex; flex-direction: column; gap: 0.75rem; max-width: 320px; }
        label { display: flex; flex-direction: column; gap: 0.25rem; }
        input, select, button { padding: 0.4rem 0.5rem; font: inherit; }
    </style>
</head>

<body>
    <?php include_once 'header.php'; ?>
    <?php include_once $view; ?>
    <?php include_once 'footer.php'; ?>
</body>

</html>