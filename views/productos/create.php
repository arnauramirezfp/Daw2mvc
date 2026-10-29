<h1>Crear producto</h1>
<p><a href="?controller=producto">Volver al listado</a></p>

<form action="?controller=producto&action=store" method="POST">
    <label>
        Nombre
        <input type="text" name="nombre" id="nombre" required maxlength="100">
    </label>

    <label>
        Categoria Id
        <input type="text" name="categoria_id" id="categoria_id" required maxlength="100">
    </label>

    <label>
        Descripcion
        <input type="text" name="descripcion" id="descripcion" required>
    </label>

    <label>
        Precio
        <input type="number" name="precio" id="precio" step="0.01" min="0" required>
    </label>

    <button type="submit">Guardar</button>
</form>
