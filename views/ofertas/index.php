<?php // Variables: $ofertas = [['oferta' => Oferta, 'productos' => [Producto]], ...] ?>
<h1 class="mb-2">Ofertas</h1>
<p class="text-secondary mb-4">Promociones disponibles hoy. El descuento se aplica automáticamente en tu carrito.</p>

<?php if (empty($ofertas)): ?>
    <div class="cl-card p-5 text-center">No hay ofertas disponibles ahora mismo.</div>
<?php else: ?>
    <div class="row g-4">
        <?php foreach ($ofertas as ['oferta' => $o, 'productos' => $productos]): ?>
            <?php
            $etiqueta = [
                'descuento' => number_format((float) $o->getValor(), 0) . '% dto.',
                '2x1' => '2x1',
                'combo' => 'Combo ' . number_format((float) $o->getValor(), 2, ',', '.') . ' €',
                'codigo' => 'Código',
            ][$o->getTipo()] ?? $o->getTipo();
            ?>
            <div class="col-12 col-md-6 col-xl-4">
                <article class="cl-card p-4 h-100 d-flex flex-column">
                    <span class="badge cl-badge align-self-start mb-3"><?= htmlspecialchars($etiqueta, ENT_QUOTES, 'UTF-8') ?></span>
                    <h2 class="h4"><?= htmlspecialchars($o->getNombre(), ENT_QUOTES, 'UTF-8') ?></h2>
                    <p class="text-secondary"><?= htmlspecialchars((string) $o->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>

                    <?php if (!empty($productos)): ?>
                        <ul class="small mb-3">
                            <?php foreach ($productos as $p): ?>
                                <li><?= htmlspecialchars($p->getNombre(), ENT_QUOTES, 'UTF-8') ?>
                                    <span class="text-secondary">· <?= number_format((float) $p->getPrecio(), 2, ',', '.') ?> €</span></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>

                    <p class="small text-secondary mt-auto mb-3">
                        Válida desde el <?= date('d/m/Y', strtotime($o->getFechaInicio())) ?>
                        <?= $o->getFechaFin() ? 'hasta el ' . date('d/m/Y', strtotime($o->getFechaFin())) : 'sin fecha de caducidad' ?>
                    </p>

                    <form action="?controller=oferta&action=add" method="POST">
                        <input type="hidden" name="oferta_id" value="<?= (int) $o->getId() ?>">
                        <button class="btn btn-primary w-100" type="submit">
                            <?= $o->getTipo() === 'codigo' ? 'Aplicar código ' . htmlspecialchars($o->getCodigo(), ENT_QUOTES, 'UTF-8') : 'Añadir al carrito' ?>
                        </button>
                    </form>
                </article>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>