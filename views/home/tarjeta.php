<?php /* Tarjeta de producto reutilizable. Variable: $producto (Producto) */ ?>
<a class="text-decoration-none d-block h-100" href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>">
    <article class="cl-card cl-producto p-4 h-100 d-flex flex-column">
        <h3 class="h5 text-body"><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></h3>
        <p class="text-secondary flex-grow-1"><?= htmlspecialchars((string) $producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>
        <p class="fw-semibold mb-0" style="color: var(--cl-accent)"><?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €</p>
    </article>
</a>