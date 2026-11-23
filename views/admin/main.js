
let productos = [];

class AdministrarVistas {

    async cargarProductos() {
        try {
            const response = await fetch(
                "http://localhost:8000/?controller=home&action=api&funcion=todos"
            );

            const data = await response.json();

            productos = data.map(p => new Producto(
                p.id,
                p.nombre,
                p.precio,
                p.descripcion
            ));

            this.mostrarProductos();

        } catch (error) {
            console.error("Error al cargar productos:", error);
        }
    }

    mostrarProductos() {

        const contenedor = document.querySelector("#productos");

        if (!contenedor) {
            console.error("No se ha encontrado el div #productos");
            return;
        }

        let tabla = `
            <table border="1" cellpadding="10" cellspacing="0">
                <thead>
                    <tr>
                        <th>ID</th>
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
                    <td>${producto.id}</td>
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

    getProductos() {
        return productos;
    }
}


// Crear instancia
const administrarVistas = new AdministrarVistas();

administrarVistas.cargarProductos();


// Formulario para eliminar productos
const formularioEliminarProducto = document.querySelector("#eliminarProducto");

formularioEliminarProducto.addEventListener("submit", (e) => {

    e.preventDefault();

    const id = formularioEliminarProducto.querySelector("input").value;

    const producto = productos.find(p => p.id == id);

    if (producto) {
        producto.eliminar();
    } else {
        console.log("No se ha encontrado el producto");
    }

});


class Producto {

    constructor(id, nombre, precio, descripcion) {
        this.id = id;
        this.nombre = nombre;
        this.precio = precio;
        this.descripcion = descripcion;
    }

    eliminar() {
        fetch("http://localhost:8000/?controller=home&action=api&funcion=eliminar", {
            method: "DELETE",
            body: JSON.stringify(this.id)
        })
        .then(r => r.json())
        .then(r => console.log(r));
    }

    editar() {

    }
}
