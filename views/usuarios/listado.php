<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="h2 mb-0">Usuarios</h1>
    <a class="btn btn-primary" href="?controller=usuario&action=create">Crear usuario</a>
</div>

<div class="table-responsive cl-card">
    <table class="table table-hover align-middle mb-0">
        <thead>
            <tr>
                <th>Nombre</th><th>Email</th><th>Teléfono</th><th>Dirección</th>
                <th>Nacimiento</th><th>Rol</th><th class="text-end">Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($usuarios)): ?>
                <tr><td colspan="7" class="text-center text-secondary py-4">No hay usuarios todavía.</td></tr>
            <?php endif; ?>
            <?php foreach ($usuarios as $usuario): ?>
                <tr>
                    <td><?= htmlspecialchars($usuario->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($usuario->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($usuario->getTelefono(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><?= htmlspecialchars($usuario->getDireccion(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td class="text-nowrap"><?= htmlspecialchars($usuario->getFechaNacimiento(), ENT_QUOTES, 'UTF-8') ?></td>
                    <td><span class="badge text-bg-<?= $usuario->getRol() === 'admin' ? 'warning' : 'secondary' ?>"><?= htmlspecialchars($usuario->getRol(), ENT_QUOTES, 'UTF-8') ?></span></td>
                    <td class="text-end text-nowrap">
                        <a class="btn btn-sm btn-outline-light" href="?controller=usuario&action=show&id=<?= (int) $usuario->getId() ?>">Ver</a>
                        <a class="btn btn-sm btn-outline-danger" href="?controller=usuario&action=destroy&id=<?= (int) $usuario->getId() ?>">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>