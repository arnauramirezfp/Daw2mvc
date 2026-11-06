<h1>La carta</h1>

<div class="filtros-categorias">

    <a href="?controller=home&action=carta&categoria=clasicos"
       class="filtro <?= $categoriaSeleccionada === 'clasicos' ? 'activo' : '' ?>">
        Clásicos
    </a>

    <a href="?controller=home&action=carta&categoria=temporada"
       class="filtro <?= $categoriaSeleccionada === 'temporada' ? 'activo' : '' ?>">
        De temporada
    </a>

    <a href="?controller=home&action=carta&categoria=vegetarianos"
       class="filtro <?= $categoriaSeleccionada === 'vegetarianos' ? 'activo' : '' ?>">
        Vegetarianos
    </a>

    <a href="?controller=home&action=carta&categoria=combos"
       class="filtro <?= $categoriaSeleccionada === 'combos' ? 'activo' : '' ?>">
        Combos
    </a>

    <a href="?controller=home&action=carta&categoria=grupos"
       class="filtro <?= $categoriaSeleccionada === 'grupos' ? 'activo' : '' ?>">
        Para grupos
    </a>

</div>

<div class="productos">

    <?php foreach ($productos as $producto): ?>

        <article class="producto">
            <h3><?= htmlspecialchars($producto->getNombre()) ?></h3>

            <p><?= htmlspecialchars($producto->getDescripcion()) ?></p>

            <p><?= number_format($producto->getPrecio(), 2, ',', '.') ?> €</p>

        </article>

    <?php endforeach; ?>

</div>