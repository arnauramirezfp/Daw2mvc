<?php // Variables: $producto, $linea, $baseIng, $extrasDisp, $quitarSel, $anadirSel, $precioBase ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?controller=carrito">Carrito</a></li>
        <li class="breadcrumb-item active" aria-current="page">Personalizar</li>
    </ol>
</nav>

<h1 class="mb-4">Personalizar: <?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></h1>

<form class="cl-card p-4" action="?controller=carrito&action=reconfigurar" method="POST">
    <input type="hidden" name="linea" value="<?= htmlspecialchars($linea['clave'], ENT_QUOTES, 'UTF-8') ?>">

    <?php include 'views/productos/ingredientes.php'; ?>

    <div class="d-flex gap-2 mt-4">
        <button class="btn btn-primary" type="submit">Guardar cambios</button>
        <a class="btn btn-outline-light" href="?controller=carrito">Cancelar</a>
    </div>
</form>