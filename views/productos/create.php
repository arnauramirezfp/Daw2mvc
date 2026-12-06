<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="cl-card p-4">
            <h1 class="h3 mb-3">Crear producto</h1>
            <form action="?controller=producto&action=store" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="categoria_id" class="form-label">Categoría</label>
                    <select class="form-select" name="categoria_id" id="categoria_id" required>
                        <option value="">Selecciona una categoría</option>
                        <?php foreach ($categorias as $categoria): ?>
                            <option value="<?= (int) $categoria->getId() ?>"><?= htmlspecialchars($categoria->getNombre(), ENT_QUOTES, 'UTF-8') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" required>
                </div>
                <div class="mb-3">
                    <label for="precio" class="form-label">Precio (€)</label>
                    <input type="number" class="form-control" name="precio" id="precio" step="0.01" min="0" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a class="btn btn-outline-light" href="?controller=producto">Volver al listado</a>
                </div>
            </form>
        </div>
    </div>
</div>