<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h2 mb-0">Gestión de productos</h1>
    <a class="btn btn-primary" href="?controller=producto&action=create">Crear producto</a>
</div>

<div class="table-responsive cl-card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Nombre</th><th>Categoría</th><th>Descripción</th><th class="text-end">Precio</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
            <?php if (empty($productos)): ?>
                <tr><td colspan="5" class="text-center text-secondary py-4">No hay productos todavía.</td></tr>
            <?php endif; ?>
            <?php foreach ($productos as $producto): ?>
                <tr>
                    <td><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($producto->getCategoriaId(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-end text-nowrap"><?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €</td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-light" href="?controller=producto&action=show&id=<?= (int) $producto->getId() ?>">Ver</a>
                        <a class="btn btn-sm btn-outline-danger" href="?controller=producto&action=destroy&id=<?= (int) $producto->getId() ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>