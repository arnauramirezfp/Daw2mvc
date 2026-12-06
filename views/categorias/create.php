<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="cl-card p-4">
            <h1 class="h3 mb-3">Crear categoría</h1>
            <form action="?controller=categoria&action=store" method="POST">
                <div class="mb-3">
                    <label for="nombre" class="form-label">Nombre</label>
                    <input type="text" class="form-control" name="nombre" id="nombre" required maxlength="100">
                </div>
                <div class="mb-3">
                    <label for="descripcion" class="form-label">Descripción</label>
                    <input type="text" class="form-control" name="descripcion" id="descripcion" required>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Guardar</button>
                    <a class="btn btn-outline-light" href="?controller=categoria">Volver al listado</a>
                </div>
            </form>
        </div>
    </div>
</div>