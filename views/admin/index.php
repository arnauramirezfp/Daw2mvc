
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de productos</title>

    <script src="views/admin/main.js" defer></script>

    <style>
    :root {
        /* Fondos */
        --bg-primary: #141413;
        --bg-secondary: #1F1E1D;
        --bg-surface: #262624;

        /* Bordes */
        --border: #3D3D3A;

        /* Textos */
        --text-primary: #FFFFFF;
        --text-secondary: #B0AEA5;

        /* Acentos */
        --accent: #D97757;
        --accent-hover: #C56849;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    html {
        color-scheme: dark;
    }

    body {
        background-color: var(--bg-primary);
        color: var(--text-primary);
        font-family: 'Anthropic Sans', sans-serif;
    }

    a {
        color: inherit;
        text-decoration: none;
    }

    button {
        font-family: inherit;
        cursor: pointer;
    }

    input, textarea, select {
        background-color: var(--bg-secondary);
        color: var(--text-primary);
        border: 1px solid var(--border);
        border-radius: 6px;
        padding: 10px;
        font-family: inherit;
    }

    input:focus, textarea:focus, select:focus {
        outline: 1px solid var(--accent);
        border-color: var(--accent);
    }

    ::selection {
        background-color: var(--accent);
        color: white;
    }

</style>
</head>

<body>

    <main>
        <header>
            <h1>Mis productos</h1>
            <p>Gestiona y consulta todos tus productos.</p>
        </header>

        <section class="productos-container">
            <div id="productos">
                <!-- La tabla se genera desde main.js -->
            </div>
        </section>
    </main>

</body>
</html>
