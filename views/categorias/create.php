<h1>Crear producto</h1>
<p><a href="?controller=categoria">Volver al listado</a></p>

<form action="?controller=categoria&action=store" method="POST">
    <label>
        Nombre
        <input type="text" name="nombre" id="nombre" required maxlength="100">
    </label>

    <label>
        Descripcion
        <input type="text" name="descripcion" id="descripcion" required>
    </label>

    <button type="submit">Guardar</button>
</form>
