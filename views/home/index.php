<?php /* Variables: $destacados (Producto[]), $ofertas (Oferta[]). La home usa 4 secciones a todo el ancho. */ ?>

<!-- 1. HERO -->
<section class="cl-hero text-center">
    <div class="container py-5">
        <span class="badge cl-badge mb-3">Bocadillos a tu manera</span>
        <h1 class="cl-hero-title mx-auto">Pregúntate qué está por venir</h1>
        <p class="lead text-secondary mx-auto mb-4" style="max-width: 36rem">
            Elige tu bocadillo, quita lo que no te gusta, añade lo que sí y recíbelo en casa.
        </p>
        <div class="d-flex flex-column flex-sm-row justify-content-center gap-2">
            <a class="btn btn-primary btn-lg" href="?controller=home&action=carta">Ver la carta</a>
            <a class="btn btn-outline-light btn-lg" href="?controller=oferta">Ofertas de hoy</a>
        </div>
    </div>
</section>

<!-- 2. CÓMO FUNCIONA -->
<section class="py-5 border-top cl-section-alt">
    <div class="container">
        <h2 class="text-center mb-4">Así de fácil</h2>
        <div class="row g-4 text-center">
            <?php foreach ([
                ['1', 'Elige', 'Recorre la carta por categorías y abre el producto que te apetezca.'],
                ['2', 'Personaliza', 'Quita ingredientes o añade extras; el precio se actualiza al momento.'],
                ['3', 'Pide', 'Revisa el carrito, aplica tu código y confirma el pedido.'],
            ] as [$n, $titulo, $texto]): ?>
                <div class="col-12 col-md-4">
                    <div class="cl-card p-4 h-100">
                        <span class="cl-paso mx-auto mb-3"><?= $n ?></span>
                        <h3 class="h5"><?= $titulo ?></h3>
                        <p class="text-secondary mb-0"><?= $texto ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 3. LOS MÁS PEDIDOS (productos reales de la BD) -->
<section class="py-5 border-top">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <h2 class="mb-0">Los más pedidos</h2>
            <a class="cl-link" href="?controller=home&action=carta">Ver toda la carta →</a>
        </div>
        <div class="row g-4">
            <?php foreach ($destacados as $producto): ?>
                <div class="col-12 col-md-6 col-lg-4">
                    <?php include 'views/home/tarjeta.php'; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- 4. OFERTAS -->
<section class="py-5 border-top cl-section-alt">
    <div class="container">
        <div class="d-flex align-items-end justify-content-between mb-4">
            <h2 class="mb-0">Ofertas de hoy</h2>
            <a class="cl-link" href="?controller=oferta">Todas las ofertas →</a>
        </div>
        <?php if (empty($ofertas)): ?>
            <div class="cl-card p-4 text-center text-secondary">Hoy no hay ofertas activas. ¡Vuelve pronto!</div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($ofertas as $o): ?>
                    <div class="col-12 col-md-4">
                        <a class="cl-card p-4 h-100 d-block text-decoration-none" href="?controller=oferta">
                            <h3 class="h5 text-body"><?= htmlspecialchars($o->getNombre(), ENT_QUOTES, 'UTF-8') ?></h3>
                            <p class="text-secondary mb-0"><?= htmlspecialchars((string) $o->getDescripcion(), ENT_QUOTES, 'UTF-8') ?></p>
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>