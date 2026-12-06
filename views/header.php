
<?php
$unidadesCarrito = 0;
foreach (($_SESSION['carrito'] ?? []) as $lineaCab) {
    if (is_array($lineaCab)) {
        $unidadesCarrito += (int) ($lineaCab['cantidad'] ?? 0);
    }
}
unset($lineaCab);
?>

<nav class="navbar navbar-expand-lg sticky-top cl-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="?controller=home">
            <img src="/assets/img/logo.svg" alt="Claudeats" height="32">
            <img src="/assets/img/claudeats.svg" alt="" height="22">
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menuPrincipal"
            aria-controls="menuPrincipal" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menuPrincipal">

            <!-- Menú de la izquierda: Administración -->
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <?php if (Auth::isAdmin()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Administración
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="?controller=admin">Panel de administración</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="?controller=usuario">Usuarios</a></li>
                            <li><a class="dropdown-item" href="?controller=categoria">Categorías</a></li>
                            <li><a class="dropdown-item" href="?controller=producto">Productos</a></li>
                        </ul>
                    </li>
                <?php endif; ?>
            </ul>

            <!-- Menú de la derecha -->
            <ul class="navbar-nav align-items-lg-center gap-lg-2">

                <li class="nav-item">
                    <a class="nav-link" href="?controller=home&action=carta">Carta</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="?controller=oferta">Ofertas</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="?controller=carrito">
                        Carrito
                        <?php if ($unidadesCarrito > 0): ?>
                            <span class="badge rounded-pill cl-badge"><?= $unidadesCarrito ?></span>
                        <?php endif; ?>
                    </a>
                </li>

                <?php if (Auth::check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            Hola, <?= htmlspecialchars(Auth::user()['nombre'], ENT_QUOTES, 'UTF-8') ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="?controller=pedido&action=historial">Mis pedidos</a></li>
                            <li><a class="dropdown-item" href="?controller=pedido&action=ultimo">Mi último pedido</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="?controller=usuario&action=logout">Cerrar sesión</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-outline-light" href="?controller=usuario&action=login">Iniciar sesión</a>
                    </li>
                    <li class="nav-item">
                        <a class="btn btn-sm btn-light" href="?controller=usuario&action=create">Registrarse</a>
                    </li>
                <?php endif; ?>

            </ul>
        </div>
    </div>
</nav>

<?php $mensajes = Auth::pullFlash(); ?>
<?php if (!empty($mensajes)): ?>
    <div class="container mt-3">
        <?php foreach ($mensajes as $flashMsg): ?>
            <?php $clase = ['ok' => 'success', 'error' => 'danger'][$flashMsg['tipo']] ?? 'info'; ?>
            <div class="alert alert-<?= $clase ?> alert-dismissible fade show mb-2" role="alert">
                <?= htmlspecialchars($flashMsg['mensaje'], ENT_QUOTES, 'UTF-8') ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
