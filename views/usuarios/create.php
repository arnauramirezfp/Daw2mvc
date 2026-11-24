<h1>Crear usuario</h1>
<p><a href="?controller=usuario">Volver al listado</a></p>

<form action="?controller=usuario&action=store" method="POST">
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
