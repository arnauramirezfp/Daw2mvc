<h1>Detalle del usuario</h1>
<p><a href="?controller=usuario">Volver al listado</a></p>

<p><strong>Nombre:</strong> <?= htmlspecialchars($usuario->getNombre(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Email:</strong> <?= htmlspecialchars($usuario->getEmail(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Telefono:</strong> <?= htmlspecialchars($usuario->getTelefono(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Direccion:</strong> <?= htmlspecialchars($usuario->getDireccion(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Fecha de Nacimiento:</strong> <?= htmlspecialchars($usuario->getFechaNacimiento(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Rol:</strong> <?= htmlspecialchars($usuario->getRol(), ENT_QUOTES, 'UTF-8') ?></p>

<p>
    <a href="?controller=categoria&action=destroy&id=<?= (int) $usuario->getId() ?>">Eliminar</a>
</p>
