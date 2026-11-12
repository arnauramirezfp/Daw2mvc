<h1>Detalle de la categoria</h1>
<p><a href="?controller=categoria">Volver al listado</a></p>

<p><strong>Nombre:</strong> <?= htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8') ?></p>
<p><strong>Nombre:</strong> <?= htmlspecialchars($categoria->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>

<p>
    <a href="?controller=categoria&action=destroy&id=<?= (int) $categoria->getId() ?>">Eliminar</a>
</p>
