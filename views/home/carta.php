<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carta</title>
    <link rel="stylesheet" href="../../assets/css/carta.css">
    <script src="../../assets/js/carta.js"></script>
</head>
<body>
    


<h1>La carta</h1>

<div class="filtros-categorias">
    <button type="button" class="filtro activo" data-filtro="clasicos">Clásicos</button>
    <button type="button" class="filtro" data-filtro="temporada">De temporada</button>
    <button type="button" class="filtro" data-filtro="vegetarianos">Vegetarianos</button>
    <button type="button" class="filtro" data-filtro="combos">Combos</button>
    <button type="button" class="filtro" data-filtro="grupos">Para grupos</button>
</div>

<div class="productos">

    <?php foreach ($productos as $producto): ?>

        <article class="producto"
            data-categoria="<?= $producto->getCategoriaId() ?>"
            style="padding: 20px; margin: 10px; background: #333; color: white;">

            <h3><?= htmlspecialchars($producto->getNombre()) ?></h3>

            <p><?= htmlspecialchars($producto->getDescripcion()) ?></p>

            <p><?= number_format($producto->getPrecio(), 2, ',', '.') ?> €</p>

        </article>

    <?php endforeach; ?>

</div>

</body>
</html>