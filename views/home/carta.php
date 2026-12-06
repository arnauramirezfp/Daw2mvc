<?php
// Variables: $productos (de la categoría elegida), $todosProductos, $categoriaSeleccionada
$filtros = [
    'clasicos' => 'Clásicos',
    'temporada' => 'De temporada',
    'vegetarianos' => 'Vegetarianos',
    'combos' => 'Combos',
    'grupos' => 'Para grupos',
];
?>
<h1 id="h1-carta" class="mb-4">La carta</h1>

<!-- Filtros: se ajustan en varias líneas en móvil (no desbordan) -->
<ul class="nav nav-pills justify-content-center gap-2 mb-4" aria-label="Categorías">
    <?php foreach ($filtros as $clave => $nombre): ?>
        <li class="nav-item">
            <a class="nav-link <?= $categoriaSeleccionada === $clave ? 'active' : '' ?>"
               href="?controller=home&action=carta&categoria=<?= $clave ?>"><?= $nombre ?></a>
        </li>
    <?php endforeach; ?>
</ul>

<div class="row g-4 mb-5">
    <?php if (empty($productos)): ?>
        <p class="text-center text-secondary">No hay productos en esta categoría todavía.</p>
    <?php endif; ?>
    <?php foreach ($productos as $producto): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <?php include 'views/home/tarjeta.php'; ?>
        </div>
    <?php endforeach; ?>
</div>

<h2 id="h2-carta" class="mb-4">Todos los productos</h2>
<div class="row g-4">
    <?php foreach ($todosProductos as $producto): ?>
        <div class="col-12 col-md-6 col-lg-4">
            <?php include 'views/home/tarjeta.php'; ?>
        </div>
    <?php endforeach; ?>
</div>