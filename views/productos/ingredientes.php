<?php
/**
 * Selector de ingredientes (lo usan el detalle del producto y "personalizar" del carrito).
 * Variables: $producto, $baseIng (de serie), $extrasDisp (se pueden añadir),
 *            $quitarSel (ids de serie desmarcados), $anadirSel (ids extra marcados),
 *            $precioBase (precio del producto sin extras)
 * Los ingredientes y sus precios salen de la BD (producto_ingrediente / ingredientes).
 */
$quitarSel = $quitarSel ?? [];
$anadirSel = $anadirSel ?? [];
?>
<input type="hidden" name="personalizado" value="1">

<div data-personalizar data-precio-base="<?= htmlspecialchars((string) $precioBase, ENT_QUOTES, 'UTF-8') ?>">

    <h2 class="h5 mt-4">Ingredientes de serie</h2>
    <?php if (empty($baseIng)): ?>
        <p class="text-secondary">Este producto no tiene ingredientes configurados.</p>
    <?php else: ?>
        <p class="text-secondary small">Desmarca los que no quieras.</p>
        <div class="row row-cols-2 g-2">
            <?php foreach ($baseIng as $ing): ?>
                <div class="col">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="base[]" id="base<?= (int) $ing->getId() ?>"
                            value="<?= (int) $ing->getId() ?>"
                            <?= in_array((int) $ing->getId(), $quitarSel, true) ? '' : 'checked' ?>>
                        <label class="form-check-label" for="base<?= (int) $ing->getId() ?>">
                            <?= htmlspecialchars($ing->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <h2 class="h5 mt-4">Añadir ingredientes</h2>
    <?php if (empty($extrasDisp)): ?>
        <p class="text-secondary">No hay ingredientes extra disponibles.</p>
    <?php else: ?>
        <div class="row row-cols-1 row-cols-sm-2 g-2">
            <?php foreach ($extrasDisp as $ing): ?>
                <div class="col">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="extra[]" id="extra<?= (int) $ing->getId() ?>"
                            value="<?= (int) $ing->getId() ?>"
                            data-precio="<?= htmlspecialchars((string) $ing->getPrecioExtra(), ENT_QUOTES, 'UTF-8') ?>"
                            <?= in_array((int) $ing->getId(), $anadirSel, true) ? 'checked' : '' ?>>
                        <label class="form-check-label" for="extra<?= (int) $ing->getId() ?>">
                            <?= htmlspecialchars($ing->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                            <span class="text-secondary">
                                <?= (float) $ing->getPrecioExtra() > 0 ? '+' . number_format((float) $ing->getPrecioExtra(), 2, ',', '.') . ' €' : 'gratis' ?>
                            </span>
                        </label>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <p class="fs-4 mt-4 mb-0">Precio: <strong data-precio-total><?= number_format((float) $precioBase, 2, ',', '.') ?> €</strong></p>
</div>
<script src="/assets/js/personalizar.js" defer></script>