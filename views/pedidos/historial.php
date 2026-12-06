<?php // Variables: $pedidos (solo los del usuario con sesión) ?>
<h1 class="mb-4">Mis pedidos</h1>

<?php if (empty($pedidos)): ?>
    <div class="cl-card p-5 text-center">
        <p class="fs-5 mb-3">Todavía no has hecho ningún pedido.</p>
        <a class="btn btn-primary" href="?controller=home&action=carta">Ver la carta</a>
    </div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr><th>Pedido</th><th>Fecha</th><th>Estado</th><th>Pago</th><th class="text-end">Total</th><th></th></tr>
            </thead>
            <tbody>
                <?php foreach ($pedidos as $p): ?>
                    <tr>
                        <td>#<?= (int) $p->getId() ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($p->getFechaPedido())) ?></td>
                        <td><?= htmlspecialchars(ucfirst($p->getEstado()), ENT_QUOTES, 'UTF-8') ?></td>
                        <td><?= htmlspecialchars($p->getMetodoPago(), ENT_QUOTES, 'UTF-8') ?></td>
                        <td class="text-end"><?= number_format((float) $p->getTotal(), 2, ',', '.') ?> €</td>
                        <td class="text-end"><a class="btn btn-sm btn-outline-light" href="?controller=pedido&action=ver&id=<?= (int) $p->getId() ?>">Ver</a></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>