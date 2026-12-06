<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="cl-card p-4">
            <h1 class="h3 mb-3">Detalle del usuario</h1>
            <dl class="row mb-4">
                <dt class="col-sm-5">Nombre</dt>
                <dd class="col-sm-7"><?= htmlspecialchars($usuario->getNombre(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-sm-5">Email</dt>
                <dd class="col-sm-7"><?= htmlspecialchars($usuario->getEmail(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-sm-5">Teléfono</dt>
                <dd class="col-sm-7"><?= htmlspecialchars($usuario->getTelefono(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-sm-5">Dirección</dt>
                <dd class="col-sm-7"><?= htmlspecialchars($usuario->getDireccion(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-sm-5">Fecha de nacimiento</dt>
                <dd class="col-sm-7"><?= htmlspecialchars($usuario->getFechaNacimiento(), ENT_QUOTES, 'UTF-8') ?></dd>
                <dt class="col-sm-5">Rol</dt>
                <dd class="col-sm-7"><?= htmlspecialchars($usuario->getRol(), ENT_QUOTES, 'UTF-8') ?></dd>
            </dl>
            <div class="d-flex gap-2">
                <a class="btn btn-outline-light" href="?controller=usuario">Volver al listado</a>
                <a class="btn btn-outline-danger" href="?controller=usuario&action=destroy&id=<?= (int) $usuario->getId() ?>">Eliminar</a>
            </div>
        </div>
    </div>
</div>