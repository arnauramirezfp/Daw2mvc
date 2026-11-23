let productos = [];

async function cargarProductos() {
    try {
        const response = await fetch(
            "http://localhost:8000/?controller=home&action=api&funcion=todos"
        );

        const data = await response.json();

        productos = data;

        mostrarProductos();

    } catch (error) {
        console.error("Error al cargar productos:", error);
    }
}

function mostrarProductos() {
    const contenedor = document.querySelector("#productos");

    if (!contenedor) {
        console.error("No se ha encontrado el div #productos");
        return;
    }

    let tabla = `
        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Descripción</th>
                    <th>Precio</th>
                </tr>
            </thead>
            <tbody>
    `;

    productos.forEach(producto => {
        tabla += `
            <tr>
                <td>${producto.nombre}</td>
                <td>${producto.descripcion}</td>
                <td>${producto.precio} €</td>
            </tr>
        `;
    });

    tabla += `
            </tbody>
        </table>
    `;

    contenedor.innerHTML = tabla;
}

function getProductos() {
    return productos;
}

cargarProductos();