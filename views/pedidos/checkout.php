<?php // Variables: $lineas, $subtotal, $promo, $descuento, $total, $iva, $metodos, $usuario ?>
<h1 class="mb-4">Finalizar compra</h1>

<form action="?controller=pedido&action=confirmar" method="POST">
    <div class="row g-4">
        <div class="col-12 col-lg-7">
            <div class="cl-card p-4 mb-4">
                <h2 class="h5 mb-3">Resumen del pedido</h2>
                <?php foreach ($lineas as $l): ?>
                    <div class="d-flex justify-content-between gap-3 py-2 border-bottom">
                        <div>
                            <strong><?= (int) $l['cantidad'] ?> × <?= htmlspecialchars($l['producto']->getNombre(), ENT_QUOTES, 'UTF-8') ?></strong>
                            <ul class="list-unstyled small text-secondary mb-0">
                                <?php foreach ($l['quitados'] as $i): ?><li>Sin <?= htmlspecialchars($i->getNombre(), ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
                                <?php foreach ($l['anadidos'] as $i): ?><li>+ <?= htmlspecialchars($i->getNombre(), ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
                            </ul>
                        </div>
                        <span class="text-nowrap"><?= number_format($l['subtotal'], 2, ',', '.') ?> €</span>
                    </div>
                <?php endforeach; ?>
                <p class="mt-3 mb-0"><a href="?controller=carrito">Modificar carrito</a></p>
            </div>

            <div class="cl-card p-4">
                <h2 class="h5 mb-3">Método de pago</h2>
                <?php foreach ($metodos as $clave => $m): ?>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="radio" name="metodo_pago" id="pago_<?= $clave ?>" value="<?= $clave ?>" <?= $clave === 'tarjeta' ? 'checked' : '' ?> required>
                        <label class="form-check-label" for="pago_<?= $clave ?>"><?= htmlspecialchars($m['etiqueta'], ENT_QUOTES, 'UTF-8') ?></label>
                    </div>
                <?php endforeach; ?>
                <p class="small text-secondary mt-3 mb-0">Dirección de entrega: <?= htmlspecialchars((string) $usuario->getDireccion(), ENT_QUOTES, 'UTF-8') ?></p>
            </div>
        </div>

        <div class="col-12 col-lg-5">
            <div class="cl-card p-4 position-sticky" style="top: 5rem">
                <h2 class="h5 mb-3">Total</h2>
                <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= number_format($subtotal, 2, ',', '.') ?> €</span></div>
                <?php foreach ($promo['detalle'] as [$nombreOferta, $importe]): ?>
                    <div class="d-flex justify-content-between text-success small mt-1">
                        <span><?= htmlspecialchars($nombreOferta, ENT_QUOTES, 'UTF-8') ?></span><span>-<?= number_format($importe, 2, ',', '.') ?> €</span>
                    </div>
                <?php endforeach; ?>
                <hr>
                <div class="d-flex justify-content-between small text-secondary"><span>Base imponible</span><span><?= number_format($iva['base'], 2, ',', '.') ?> €</span></div>
                <div class="d-flex justify-content-between small text-secondary"><span>IVA (<?= (int) $iva['porcentaje'] ?>%) incluido</span><span><?= number_format($iva['cuota'], 2, ',', '.') ?> €</span></div>
                <hr>
                <div class="d-flex justify-content-between fs-4"><strong>Total</strong><strong><?= number_format($total, 2, ',', '.') ?> €</strong></div>
                <button class="btn btn-primary btn-lg w-100 mt-3" type="submit">Confirmar pedido</button>
            </div>
        </div>
    </div>
</form> 