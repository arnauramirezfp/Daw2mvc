/** Clases de datos del panel. Convierten los textos numéricos de la API en números y saben filtrarse. */

const contiene = (texto, buscado) =>
    String(texto ?? "").toLowerCase().includes(String(buscado).trim().toLowerCase());

export class Producto {
    constructor(d) {
        this.id = Number(d.id);
        this.categoria_id = Number(d.categoria_id);
        this.categoria = d.categoria;
        this.nombre = d.nombre;
        this.descripcion = d.descripcion ?? "";
        this.precio = Number(d.precio);
        this.activo = Number(d.activo) === 1;
    }

    /** f = { id, nombre, categoria, min, max } (cada campo vacío se ignora) */
    coincide(f) {
        return (f.id === "" || this.id === Number(f.id))
            && (f.nombre === "" || contiene(this.nombre, f.nombre))
            && (f.categoria === "" || this.categoria_id === Number(f.categoria))
            && (f.min === "" || this.precio >= Number(f.min))
            && (f.max === "" || this.precio <= Number(f.max));
    }
}

export class Pedido {
    constructor(d) {
        this.id = Number(d.id);
        this.usuario_id = Number(d.usuario_id);
        this.usuario = d.usuario;
        this.email = d.email;
        this.estado = d.estado;
        this.estado_pago = d.estado_pago;
        this.metodo_pago = d.metodo_pago;
        this.fecha = d.fecha_pedido;
        this.subtotal = Number(d.subtotal);
        this.descuento = Number(d.descuento);
        this.total = Number(d.total);
        this.lineas = (d.lineas ?? []).map(l => ({
            ...l,
            precio_unitario: Number(l.precio_unitario),
            cantidad: Number(l.cantidad),
            subtotal: Number(l.subtotal),
        }));
    }

    /** f = { id, cliente, estado, min, max } */
    coincide(f) {
        return (f.id === "" || this.id === Number(f.id))
            && (f.cliente === "" || contiene(this.usuario, f.cliente) || contiene(this.email, f.cliente))
            && (f.estado === "" || this.estado === f.estado)
            && (f.min === "" || this.total >= Number(f.min))
            && (f.max === "" || this.total <= Number(f.max));
    }
}

export class Usuario {
    constructor(d) {
        this.id = Number(d.id);
        this.nombre = d.nombre;
        this.email = d.email;
        this.telefono = d.telefono;
        this.rol = d.rol;
        this.registro = d.fecha_registro;
        this.num_pedidos = Number(d.num_pedidos);
        this.gastado = Number(d.gastado);
    }
}