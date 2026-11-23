
class AdministrarVistas {

    constructor() {
        this.productos = [];
        this.cargarProductos();
    }

    async cargarProductos() {
        try {
            const response = await fetch(
                "http://localhost:8000/?controller=home&action=api&funcion=todos"
            );

            const data = await response.json();

            this.productos = data;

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
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
        `;

        this.productos.forEach(producto => {
            tabla += `
                <tr>
                    <td>${producto.nombre}</td>
                    <td>${producto.descripcion}</td>
                    <td>${producto.precio} €</td>
                    <td>
                        <button onclick="administrarVistas.eliminar(${producto.id})">
                            Eliminar
                        </button>
                    </td>
                </tr>
            `;
        });

        tabla += `
                </tbody>
            </table>
        `;

        contenedor.innerHTML = tabla;
    }

    async eliminar(id) {
        try {
            const response = await fetch(
                `http://localhost:8000/?controller=home&action=api&funcion=eliminar&id=${id}`,
                {
                    method: "DELETE"
                }
            );

            if (!response.ok) {
                throw new Error("Error al eliminar el producto");
            }

            this.productos = this.productos.filter(
                producto => producto.id != id
            );

            this.mostrarProductos();

        } catch (error) {
            console.error("Error al eliminar:", error);
        }
    }

    editar(id) {
        const producto = this.productos.find(
            producto => producto.id == id
        );

        if (!producto) {
            console.error("Producto no encontrado");
            return;
        }

        console.log("Producto a editar:", producto);

        // Aquí puedes abrir un formulario de edición.
    }

    getProductos() {
        return this.productos;
    }
}

const administrarVistas = new AdministrarVistas();
