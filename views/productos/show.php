<?php // Variables: $producto, $categoria, $baseIng, $extrasDisp, $precioBase ?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?controller=home&action=carta">Carta</a></li>
        <li class="breadcrumb-item active" aria-current="page"><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></li>
    </ol>
</nav>

<div class="row g-4">
    <div class="col-12 col-lg-5">
        <div class="cl-card p-4 h-100">
            <?php if ($categoria): ?>
                <span class="badge text-bg-secondary mb-3"><?= htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8') ?></span>
            <?php endif; ?>
            <h1 class="mb-3"><?= htmlspecialchars($producto->getNombre(), ENT_QUOTES, 'UTF-8') ?></h1>
            <p class="text-secondary fs-5"><?= htmlspecialchars((string) $producto->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>
            <p class="fs-3 mb-0"><?= number_format((float) $producto->getPrecio(), 2, ',', '.') ?> €</p>
            <?php if (Auth::isAdmin()): ?>
                <hr>
                <a class="btn btn-sm btn-outline-danger" href="?controller=producto&action=destroy&id=<?= (int) $producto->getId() ?>"
                    onclick="return confirm('¿Eliminar este producto?')">Eliminar producto</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="col-12 col-lg-7">
        <form class="cl-card p-4" action="?controller=carrito&action=add" method="POST">
            <h2 class="h4">Hazlo a tu manera</h2>
            <input type="hidden" name="producto_id" value="<?= (int) $producto->getId() ?>">

            <?php include 'views/productos/ingredientes.php'; ?>

            <div class="d-flex flex-wrap align-items-end gap-3 mt-4">
                <div>
                    <label for="cantidad" class="form-label">Cantidad</label>
                    <input class="form-control" style="width: 6rem" type="number" id="cantidad" name="cantidad" value="1" min="1" max="20">
                </div>
                <button type="submit" class="btn btn-primary btn-lg">Añadir al carrito</button>
            </div>
        </form>
    </div>
</div>