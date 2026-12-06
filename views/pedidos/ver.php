<?php // Variables: $pedido, $lineas (con 'ingredientes'), $iva ?>
<?php
$estados = ['pendiente' => 'secondary', 'confirmado' => 'info', 'preparando' => 'warning', 'enviado' => 'primary', 'entregado' => 'success', 'cancelado' => 'danger'];
$colorEstado = $estados[$pedido->getEstado()] ?? 'secondary';
?>
<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="?controller=pedido&action=historial">Mis pedidos</a></li>
        <li class="breadcrumb-item active" aria-current="page">Pedido nº <?= (int) $pedido->getId() ?></li>
    </ol>
</nav>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <h1 class="mb-0">Pedido nº <?= (int) $pedido->getId() ?></h1>
    <span class="badge text-bg-<?= $colorEstado ?> fs-6"><?= htmlspecialchars(ucfirst($pedido->getEstado()), ENT_QUOTES, 'UTF-8') ?></span>
</div>

<p class="text-secondary">
    <?= date('d/m/Y H:i', strtotime($pedido->getFechaPedido())) ?> ·
    Pago: <?= htmlspecialchars($pedido->getMetodoPago(), ENT_QUOTES, 'UTF-8') ?> (<?= htmlspecialchars($pedido->getEstadoPago(), ENT_QUOTES, 'UTF-8') ?>)
</p>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <?php foreach ($lineas as $l): ?>
            <?php
            $quitados = array_filter($l['ingredientes'], fn($i) => $i['accion'] === 'quitado');
            $anadidos = array_filter($l['ingredientes'], fn($i) => $i['accion'] === 'añadido');
            $incluidos = array_filter($l['ingredientes'], fn($i) => $i['accion'] === 'incluido');
            ?>
            <div class="cl-card p-3 p-md-4 mb-3">
                <div class="d-flex justify-content-between gap-3">
                    <div>
                        <h2 class="h5 mb-1"><?= (int) $l['cantidad'] ?> × <?= htmlspecialchars($l['nombre_producto'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <ul class="list-unstyled small text-secondary mb-0">
                            <?php if (!empty($incluidos)): ?>
                                <li>Lleva: <?= htmlspecialchars(implode(', ', array_column($incluidos, 'nombre_ingrediente')), ENT_QUOTES, 'UTF-8') ?></li>
                            <?php endif; ?>
                            <?php foreach ($quitados as $i): ?><li>Sin <?= htmlspecialchars($i['nombre_ingrediente'], ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
                            <?php foreach ($anadidos as $i): ?>
                                <li>+ <?= htmlspecialchars($i['nombre_ingrediente'], ENT_QUOTES, 'UTF-8') ?>
                                    (<?= (float) $i['precio_extra'] > 0 ? '+' . number_format((float) $i['precio_extra'], 2, ',', '.') . ' €' : 'gratis' ?>)</li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                    <div class="text-end text-nowrap">
                        <div class="text-secondary small"><?= number_format((float) $l['precio_unitario'], 2, ',', '.') ?> € / ud.</div>
                        <div class="fs-5"><?= number_format((float) $l['subtotal'], 2, ',', '.') ?> €</div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <div class="col-12 col-lg-4">
        <div class="cl-card p-4">
            <h2 class="h5 mb-3">Importes</h2>
            <div class="d-flex justify-content-between"><span>Subtotal</span><span><?= number_format((float) $pedido->getSubtotal(), 2, ',', '.') ?> €</span></div>
            <?php if ((float) $pedido->getDescuento() > 0): ?>
                <div class="d-flex justify-content-between text-success"><span>Descuentos</span><span>-<?= number_format((float) $pedido->getDescuento(), 2, ',', '.') ?> €</span></div>
            <?php endif; ?>
            <div class="d-flex justify-content-between small text-secondary mt-2"><span>Base imponible</span><span><?= number_format($iva['base'], 2, ',', '.') ?> €</span></div>
            <div class="d-flex justify-content-between small text-secondary"><span>IVA (<?= (int) $iva['porcentaje'] ?>%) incluido</span><span><?= number_format($iva['cuota'], 2, ',', '.') ?> €</span></div>
            <hr>
            <div class="d-flex justify-content-between fs-4"><strong>Total</strong><strong><?= number_format((float) $pedido->getTotal(), 2, ',', '.') ?> €</strong></div>

            <?php if (in_array($pedido->getEstado(), ['pendiente', 'confirmado'], true)): ?>
                <form class="mt-3" action="?controller=pedido&action=cancelar" method="POST" onsubmit="return confirm('¿Cancelar este pedido?')">
                    <input type="hidden" name="id" value="<?= (int) $pedido->getId() ?>">
                    <button class="btn btn-outline-danger w-100" type="submit">Cancelar pedido</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>