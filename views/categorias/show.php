<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="cl-card p-4">
            <h1 class="h3 mb-3">Detalle de la categoría</h1>
            <dl class="row mb-4">
                <dt class="col-sm-4">Nombre</dt>
                <dd class="col-sm-8"><?= htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-sm-4">Descripción</dt>
                <dd class="col-sm-8"><?= htmlspecialchars($categoria->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></dd>
            </dl>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-light" href="?controller=categoria">Volver al listado</a>
                <a class="btn btn-outline-danger" href="?controller=categoria&action=destroy&id=<?= (int) $categoria->getId() ?>">Eliminar</a>
            </div>
        </div>
    </div>
</div>