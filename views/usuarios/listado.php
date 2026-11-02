<h1>Usuarios</h1>
<p><a href="?controller=usuario&action=create">Crear producto</a></p>

<table>
    <tr>
        <th>Nombre</th>
        <th>Email</th>
        <th>Telefono</th>
        <th>Direccion</th>
        <th>Fecha de Nacimiento</th>
        <th>Rol</th>
        <th>Acciones</th>
    </tr>
    <?php if (empty($usuarios)) { ?>
        <tr>
            <td colspan="4">No hay usuarios todavía.</td>
        </tr>
    <?php } ?>
    <?php foreach ($usuarios as $usuario) { ?>
        <tr>
            <td><?= htmlspecialchars($usuario->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($usuario->getEmail(), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($usuario->getTelefono(), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($usuario->getDireccion(), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($usuario->getFechaNacimiento(), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($usuario->getRol(), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="?controller=usuario&action=show&id=<?= (int) $usuario->getId() ?>">Ver</a>
                <a href="?controller=usuario&action=destroy&id=<?= (int) $usuario->getId() ?>">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>
