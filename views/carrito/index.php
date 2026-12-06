<?php // Variables: $lineas, $subtotal, $promo (descuento, detalle), $descuento, $total ?>
<h1 class="mb-4">Tu carrito</h1>

<?php if (empty($lineas)): ?>
    <div class="cl-card p-5 text-center">
        <p class="fs-5 mb-3">Tu carrito está vacío.</p>
        <a class="btn btn-primary" href="?controller=home&action=carta">Ver la carta</a>
    </div>
<?php else: ?>
    <div class="row g-4">
        <div class="col-12 col-lg-8">
            <?php foreach ($lineas as $l): ?>
                <div class="cl-card p-3 p-md-4 mb-3">
                    <div class="d-flex justify-content-between gap-3">
                        <div>
                            <h2 class="h5 mb-1">
                                <a class="text-reset text-decoration-none" href="?controller=producto&action=show&id=<?= (int) $l['producto']->getId() ?>">
                                    <?= htmlspecialchars($l['producto']->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                </a>
                            </h2>
                            <ul class="list-unstyled small text-secondary mb-2">
                                <?php foreach ($l['quitados'] as $i): ?>
                                    <li>Sin <?= htmlspecialchars($i->getNombre(), ENT_QUOTES, 'UTF-8') ?></li>
                                <?php endforeach; ?>
                                <?php foreach ($l['anadidos'] as $i): ?>
                                    <li>+ <?= htmlspecialchars($i->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                        (<?= (float) $i->getPrecioExtra() > 0 ? '+' . number_format((float) $i->getPrecioExtra(), 2, ',', '.') . ' €' : 'gratis' ?>)</li>
                                <?php endforeach; ?>
                                <?php if (empty($l['quitados']) && empty($l['anadidos'])): ?>
                                    <li>Receta original</li>
                                <?php endif; ?>
                            </ul>
                            <a class="small" href="?controller=carrito&action=editar&linea=<?= htmlspecialchars($l['clave'], ENT_QUOTES, 'UTF-8') ?>">Personalizar ingredientes</a>
                        </div>
                        <div class="text-end text-nowrap">
                            <div class="text-secondary small"><?= number_format($l['precio_unitario'], 2, ',', '.') ?> € / ud.</div>
                            <div class="fs-5"><?= number_format($l['subtotal'], 2, ',', '.') ?> €</div>
                        </div>
                    </div>

                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <form class="d-flex gap-2" action="?controller=carrito&action=update" method="POST">
                            <input type="hidden" name="linea" value="<?= htmlspecialchars($l['clave'], ENT_QUOTES, 'UTF-8') ?>">
                            <input class="form-control form-control-sm" style="width: 5rem" type="number" name="cantidad"
                                value="<?= (int) $l['cantidad'] ?>" min="1" max="20" aria-label="Cantidad">
                            <button class="btn btn-sm btn-outline-light" type="submit">Actualizar</button>
                        </form>
                        <form action="?controller=carrito&action=remove" method="POST">
                            <input type="hidden" name="linea" value="<?= htmlspecialchars($l['clave'], ENT_QUOTES, 'UTF-8') ?>">
                            <button class="btn btn-sm btn-outline-danger" type="submit">Quitar</button>
                        </form>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="col-12 col-lg-4">
            <div class="cl-card p-4 position-sticky" style="top: 5rem">
                <h2 class="h5 mb-3">Resumen</h2>
                <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= number_format($subtotal, 2, ',', '.') ?> €</span></div>
                <?php foreach ($promo['detalle'] as [$nombreOferta, $importe]): ?>
                    <div class="d-flex justify-content-between text-success small mt-1">
                        <span><?= htmlspecialchars($nombreOferta, ENT_QUOTES, 'UTF-8') ?></span>
                        <span>-<?= number_format($importe, 2, ',', '.') ?> €</span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between fs-5"><strong>Total</strong><strong><?= number_format($total, 2, ',', '.') ?> €</strong></div>

                <?php if (Carrito::getCodigo()): ?>
                    <form class="d-flex justify-content-between align-items-center mt-3" action="?controller=carrito&action=quitarCodigo" method="POST">
                        <span class="small">Código <strong><?= htmlspecialchars(Carrito::getCodigo(), ENT_QUOTES, 'UTF-8') ?></strong></span>
                        <button class="btn btn-sm btn-outline-light" type="submit">Quitar</button>
                    </form>
                <?php else: ?>
                    <form class="input-group mt-3" action="?controller=carrito&action=aplicarCodigo" method="POST">
                        <input class="form-control" type="text" name="codigo" placeholder="Código promocional" aria-label="Código promocional">
                        <button class="btn btn-outline-light" type="submit">Aplicar</button>
                    </form>
                <?php endif; ?>

                <?php if (!Auth::check()): ?>
                    <p class="small text-secondary mt-3 mb-0">Para finalizar la compra necesitas iniciar sesión.</p>
                <?php endif; ?>
                <a class="btn btn-primary w-100 mt-3" href="?controller=pedido&action=checkout">Finalizar compra</a>
            </div>
        </div>
    </div>
<?php endif; ?>