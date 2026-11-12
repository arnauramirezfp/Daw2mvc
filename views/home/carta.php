<h1 id="h1-carta">La carta</h1>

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

        <a href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>">
            <article class="producto">
                <h3><?= htmlspecialchars($producto->getNombre()) ?></h3>

                <p><?= htmlspecialchars($producto->getDescripcion()) ?></p>

                <p><?= number_format($producto->getPrecio(), 2, ',', '.') ?> €</p>

            </article>
        </a>

    <?php endforeach; ?>

</div>

<h2 id="h2-carta">Todos los productos</h2>
<div class="todos-productos">

    <?php foreach ($todosProductos as $producto): ?>

        <a href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>">
            <article class="producto">
                <h3><?= htmlspecialchars($producto->getNombre()) ?></h3>

                <p><?= htmlspecialchars($producto->getDescripcion()) ?></p>

                <p><?= number_format($producto->getPrecio(), 2, ',', '.') ?> €</p>

            </article>
        </a>

    <?php endforeach; ?>
</div>