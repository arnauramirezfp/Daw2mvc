<?php
$v = fn($campo) => htmlspecialchars($old[$campo] ?? '', ENT_QUOTES, 'UTF-8');
$invalido = fn($campo) => isset($errores[$campo]) ? ' is-invalid' : '';
$e = fn($campo) => isset($errores[$campo])
    ? '<div class="invalid-feedback">' . htmlspecialchars($errores[$campo], ENT_QUOTES, 'UTF-8') . '</div>'
    : '';
?>
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-8 col-xl-6">
        <div class="cl-card p-4">
            <h1 class="h3 mb-1">Crear cuenta</h1>
            <p class="text-secondary">¿Ya tienes cuenta? <a href="?controller=usuario&action=login">Inicia sesión</a></p>

            <form action="?controller=usuario&action=store" method="POST" novalidate>
                <div class="row g-3">
                    <div class="col-12 col-md-6">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control<?= $invalido('nombre') ?>" id="nombre" name="nombre" required value="<?= $v('nombre') ?>">
                        <?= $e('nombre') ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control<?= $invalido('email') ?>" id="email" name="email" required value="<?= $v('email') ?>">
                        <?= $e('email') ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password" class="form-label">Contraseña</label>
                        <input type="password" class="form-control<?= $invalido('password') ?>" id="password" name="password" required autocomplete="new-password">
                        <?= $e('password') ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="password2" class="form-label">Repite la contraseña</label>
                        <input type="password" class="form-control<?= $invalido('password2') ?>" id="password2" name="password2" required autocomplete="new-password">
                        <?= $e('password2') ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control<?= $invalido('telefono') ?>" id="telefono" name="telefono" required value="<?= $v('telefono') ?>">
                        <?= $e('telefono') ?>
                    </div>
                    <div class="col-12 col-md-6">
                        <label for="fecha_nacimiento" class="form-label">Fecha de nacimiento</label>
                        <input type="date" class="form-control<?= $invalido('fecha_nacimiento') ?>" id="fecha_nacimiento" name="fecha_nacimiento" required value="<?= $v('fecha_nacimiento') ?>">
                        <?= $e('fecha_nacimiento') ?>
                    </div>
                    <div class="col-12">
                        <label for="direccion" class="form-label">Dirección</label>
                        <input type="text" class="form-control<?= $invalido('direccion') ?>" id="direccion" name="direccion" required value="<?= $v('direccion') ?>">
                        <?= $e('direccion') ?>
                    </div>
                    <div class="col-12">
                        <button type="submit" class="btn btn-primary w-100">Registrarme</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>