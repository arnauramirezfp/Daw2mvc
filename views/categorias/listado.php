<h1>Listado de Categorias</h1>
<p><a href="?controller=categoria&action=create">Crear categoria</a></p>

<table>
    <tr>
        <th>Nombre</th>
        <th>Descripcion</th>
        <th>Acciones</th>
    </tr>
    <?php if (empty($categorias)) { ?>
        <tr>
            <td colspan="4">No hay categorias todavía.</td>
        </tr>
    <?php } ?>
    <?php foreach ($categorias as $categoria) { ?>
        <tr>
            <td><?= htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8') ?></td>
            <td><?= htmlspecialchars($categoria->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></td>
            <td>
                <a href="?controller=categoria&action=show&id=<?= (int) $categoria->getId() ?>">Ver</a>
                <a href="?controller=categoria&action=destroy&id=<?= (int) $categoria->getId() ?>">Eliminar</a>
            </td>
        </tr>
    <?php } ?>
</table>
