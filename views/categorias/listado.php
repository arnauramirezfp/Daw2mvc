<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h2 mb-0">Categorías</h1>
    <a class="btn btn-primary" href="?controller=categoria&action=create">Crear categoría</a>
</div>

<div class="table-responsive cl-card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr><th>Nombre</th><th>Descripción</th><th class="text-end">Acciones</th></tr>
        </thead>
        <tbody>
            <?php if (empty($categorias)): ?>
                <tr><td colspan="3" class="text-center text-secondary py-4">No hay categorías todavía.</td></tr>
            <?php endif; ?>
            <?php foreach ($categorias as $categoria): ?>
                <tr>
                    <td><?= htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($categoria->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-light" href="?controller=categoria&action=show&id=<?= (int) $categoria->getId() ?>">Ver</a>
                        <a class="btn btn-sm btn-outline-danger" href="?controller=categoria&action=destroy&id=<?= (int) $categoria->getId() ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>