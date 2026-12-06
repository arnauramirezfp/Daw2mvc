<div class="text-center py-5">
    <p class="display-1 mb-2"><?= (int) $errorCode ?></p>
    <p class="fs-5 text-secondary"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></p>
    <a class="btn btn-primary" href="?controller=home">Volver al inicio</a>
</div>