import { Producto, Pedido, Usuario } from "./Modelos.js";

/* ---------- utilidades ---------- */

// Todo texto que viene de la BD se escapa antes de meterlo en innerHTML (evita XSS)
const esc = (t) => String(t ?? "").replace(/[&<>"']/g, (c) =>
    ({ "&": "&amp;", "<": "&lt;", ">": "&gt;", '"': "&quot;", "'": "&#39;" }[c]));
const eur = (n) => Number(n).toFixed(2).replace(".", ",") + " €";
const fecha = (f) => (f ? String(f).slice(0, 16).replace("T", " ") : "");

const ESTADOS = ["pendiente", "confirmado", "preparando", "enviado", "entregado", "cancelado"];
const ESTADOS_PAGO = ["pendiente", "pagado", "fallido"];
const COLOR_ESTADO = {
    pendiente: "secondary", confirmado: "info", preparando: "warning",
    enviado: "primary", entregado: "success", cancelado: "danger",
};

const ORDEN_PRODUCTOS = {
    "id-asc": (a, b) => a.id - b.id,
    "nombre-asc": (a, b) => a.nombre.localeCompare(b.nombre, "es"),
    "nombre-desc": (a, b) => b.nombre.localeCompare(a.nombre, "es"),
    "precio-asc": (a, b) => a.precio - b.precio,
    "precio-desc": (a, b) => b.precio - a.precio,
};
const ORDEN_PEDIDOS = {
    "id-desc": (a, b) => b.id - a.id,
    "id-asc": (a, b) => a.id - b.id,
    "total-desc": (a, b) => b.total - a.total,
    "total-asc": (a, b) => a.total - b.total,
    "cliente-asc": (a, b) => a.usuario.localeCompare(b.usuario, "es"),
};

/**
 * Gestiona las vistas del panel (SPA): login, productos, pedidos y usuarios.
 * Cambia de vista mostrando/ocultando secciones y pide los datos con fetch (a través de ApiClient),
 * así que nunca se recarga la página.
 */
export class AdministrarVistas {
    constructor(api, preferencias) {
        this.api = api;
        this.prefs = preferencias;
        this.productos = [];
        this.categorias = [];
        this.pedidos = [];
        this.usuarios = [];
        this.pedidoAbierto = null;

        this.$ = (sel) => document.querySelector(sel);
        this.modalProducto = bootstrap.Modal.getOrCreateInstance(this.$("#modal-producto"));
        this.modalPedido = bootstrap.Modal.getOrCreateInstance(this.$("#modal-pedido"));
    }

    // ---------- arranque ----------

    async iniciar() {
        this.enlazarEventos();
        document.addEventListener("admin:sesion-caducada", () => {
            this.mostrarLogin();
            this.alerta("La sesión ha caducado. Vuelve a iniciar sesión.", "warning");
        });

        if (!this.api.token) return this.mostrarLogin();
        try {
            await this.api.me();           // el servidor confirma que el token sigue valiendo y que es admin
            await this.mostrarPanel();
        } catch {
            this.api.cerrarSesion();
            this.mostrarLogin();
        }
    }

    mostrarLogin() {
        this.$("#vista-panel").classList.add("d-none");
        this.$("#vista-login").classList.remove("d-none");
    }

    async mostrarPanel() {
        this.$("#vista-login").classList.add("d-none");
        this.$("#vista-panel").classList.remove("d-none");
        this.$("#admin-nombre").textContent = this.api.usuario?.nombre ?? "";
        this.prepararOrdenes();
        await this.mostrarVista(this.prefs.obtener("vista", "productos"));
    }

    // ---------- navegación entre vistas ----------

    async mostrarVista(nombre) {
        if (!["productos", "pedidos", "usuarios"].includes(nombre)) nombre = "productos";
        this.prefs.guardar("vista", nombre);

        document.querySelectorAll("[data-vista]").forEach((b) =>
            b.classList.toggle("active", b.dataset.vista === nombre));
        document.querySelectorAll(".vista").forEach((s) =>
            s.classList.toggle("d-none", s.id !== "vista-" + nombre));

        try {
            if (nombre === "productos") await this.cargarProductos();
            if (nombre === "pedidos") await this.cargarPedidos();
            if (nombre === "usuarios") await this.cargarUsuarios();
        } catch (e) {
            this.alerta(e.message, "danger");
        }
    }

    // ---------- eventos ----------

    enlazarEventos() {
        this.$("#form-login").addEventListener("submit", (e) => this.login(e));
        this.$("#btn-logout").addEventListener("click", () => this.logout());

        // Un único listener por tipo: los botones de las tablas llevan data-accion y data-id
        document.addEventListener("click", (e) => {
            const el = e.target.closest("[data-accion], [data-vista]");
            if (!el) return;
            if (el.dataset.vista) return this.mostrarVista(el.dataset.vista);
            this.accion(el.dataset.accion, Number(el.dataset.id), el);
        });

        // Filtros y orden: se aplican al escribir, sin pedir nada al servidor
        document.querySelectorAll("#filtros-productos input, #filtros-productos select").forEach((c) =>
            c.addEventListener("input", () => this.pintarProductos()));
        document.querySelectorAll("#filtros-pedidos input, #filtros-pedidos select").forEach((c) =>
            c.addEventListener("input", () => this.pintarPedidos()));
        this.$("#orden-productos").addEventListener("change", (e) => {
            this.prefs.guardar("ordenProductos", e.target.value);
        });
        this.$("#orden-pedidos").addEventListener("change", (e) => {
            this.prefs.guardar("ordenPedidos", e.target.value);
        });

        this.$("#form-producto").addEventListener("submit", (e) => this.guardarProducto(e));
        this.$("#form-linea").addEventListener("submit", (e) => this.anadirLinea(e));
        this.$("#form-estado").addEventListener("submit", (e) => this.guardarEstado(e));
        this.$("#form-precio").addEventListener("submit", (e) => this.guardarPrecio(e));
    }

    accion(nombre, id) {
        const acciones = {
            "producto-nuevo": () => this.abrirProducto(null),
            "producto-editar": () => this.abrirProducto(id),
            "producto-eliminar": () => this.eliminarProducto(id),
            "filtros-productos-limpiar": () => this.limpiarFiltros("#filtros-productos", () => this.pintarProductos()),
            "filtros-pedidos-limpiar": () => this.limpiarFiltros("#filtros-pedidos", () => this.pintarPedidos()),
            "pedido-abrir": () => this.abrirPedido(id),
            "linea-quitar": () => this.quitarLinea(id),
            "usuario-historial": () => this.verHistorial(id),
            "preferencias-borrar": () => { this.prefs.borrar(); this.alerta("Preferencias del panel restablecidas.", "info"); },
        };
        acciones[nombre]?.();
    }

    limpiarFiltros(selector, repintar) {
        document.querySelectorAll(`${selector} input`).forEach((i) => (i.value = ""));
        document.querySelectorAll(`${selector} select`).forEach((s) => (s.value = ""));
        repintar();
    }

    // ---------- sesión ----------

    async login(e) {
        e.preventDefault();
        const f = e.target;
        try {
            await this.api.login(f.email.value, f.password.value);
            f.reset();
            this.$("#alerta").innerHTML = "";
            await this.mostrarPanel();
        } catch (err) {
            this.alerta(err.message, "danger");
        }
    }

    logout() {
        this.api.cerrarSesion();
        this.productos = this.pedidos = this.usuarios = [];
        this.mostrarLogin();
    }

    alerta(mensaje, tipo = "success") {
        this.$("#alerta").innerHTML =
            `<div class="alert alert-${tipo} alert-dismissible fade show" role="alert">${esc(mensaje)}
             <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button></div>`;
    }

    // ---------- órdenes guardados en localStorage ----------

    prepararOrdenes() {
        this.$("#orden-productos").value = this.prefs.obtener("ordenProductos", "id-asc");
        this.$("#orden-pedidos").value = this.prefs.obtener("ordenPedidos", "id-desc");
    }

    // ---------- PRODUCTOS ----------

    async cargarProductos() {
        const [prods, cats] = await Promise.all([this.api.productos(), this.api.categorias()]);
        this.productos = prods.map((p) => new Producto(p));
        this.categorias = cats;
        this.rellenarCategorias();
        this.pintarProductos();
    }

    rellenarCategorias() {
        const opciones = this.categorias.map((c) => `<option value="${c.id}">${esc(c.nombre)}</option>`).join("");
        const actual = this.$("#f-prod-categoria").value;
        this.$("#f-prod-categoria").innerHTML = `<option value="">Todas las categorías</option>${opciones}`;
        this.$("#f-prod-categoria").value = actual;
        this.$("#p-categoria").innerHTML = `<option value="">Elige…</option>${opciones}`;
    }

    filtrosProductos() {
        return {
            id: this.$("#f-prod-id").value, nombre: this.$("#f-prod-nombre").value,
            categoria: this.$("#f-prod-categoria").value,
            min: this.$("#f-prod-min").value, max: this.$("#f-prod-max").value,
        };
    }

    pintarProductos() {
        const orden = ORDEN_PRODUCTOS[this.$("#orden-productos").value] ?? ORDEN_PRODUCTOS["id-asc"];
        const f = this.filtrosProductos();
        const lista = this.productos.filter((p) => p.coincide(f)).sort(orden);

        // reduce: precio medio y nº de productos por categoría
        const media = lista.length ? lista.reduce((s, p) => s + p.precio, 0) / lista.length : 0;
        const porCategoria = lista.reduce((acc, p) => ({ ...acc, [p.categoria]: (acc[p.categoria] ?? 0) + 1 }), {});
        this.$("#resumen-productos").innerHTML =
            `<span class="badge text-bg-dark border">${lista.length} de ${this.productos.length} productos</span>
             <span class="badge text-bg-dark border">Precio medio ${eur(media)}</span>` +
            Object.entries(porCategoria).map(([c, n]) =>
                `<span class="badge text-bg-secondary">${esc(c)}: ${n}</span>`).join("");

        this.$("#tabla-productos").innerHTML = lista.length
            ? lista.map((p) => `
                <tr>
                    <td>${p.id}</td>
                    <td class="fw-semibold">${esc(p.nombre)}<div class="small text-secondary text-truncate" style="max-width:260px">${esc(p.descripcion)}</div></td>
                    <td>${esc(p.categoria)}</td>
                    <td class="text-end">${eur(p.precio)}</td>
                    <td>${p.activo ? '<span class="badge text-bg-success">Visible</span>' : '<span class="badge text-bg-secondary">Oculto</span>'}</td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-outline-light" data-accion="producto-editar" data-id="${p.id}">Editar</button>
                        <button class="btn btn-sm btn-outline-danger" data-accion="producto-eliminar" data-id="${p.id}">Eliminar</button>
                    </td>
                </tr>`).join("")
            : `<tr><td colspan="6" class="text-center text-secondary py-4">Ningún producto coincide con los filtros.</td></tr>`;
    }

    abrirProducto(id) {
        const p = id === null ? null : this.productos.find((x) => x.id === id);
        const f = this.$("#form-producto");
        f.reset();
        this.$("#modal-producto-titulo").textContent = p ? `Editar producto #${p.id}` : "Nuevo producto";
        f.id.value = p?.id ?? "";
        f.nombre.value = p?.nombre ?? "";
        f.categoria_id.value = p?.categoria_id ?? "";
        f.precio.value = p?.precio ?? "";
        f.descripcion.value = p?.descripcion ?? "";
        f.activo.checked = p ? p.activo : true;
        this.modalProducto.show();
    }

    async guardarProducto(e) {
        e.preventDefault();
        const f = e.target;
        const datos = {
            nombre: f.nombre.value, categoria_id: Number(f.categoria_id.value),
            precio: f.precio.value, descripcion: f.descripcion.value, activo: f.activo.checked,
        };
        try {
            if (f.id.value) await this.api.editarProducto(f.id.value, datos);
            else await this.api.crearProducto(datos);
            this.modalProducto.hide();
            this.alerta(f.id.value ? "Producto actualizado." : "Producto creado.");
            await this.cargarProductos();
        } catch (err) {
            this.$("#error-producto").textContent = err.message;
        }
    }

    async eliminarProducto(id) {
        const p = this.productos.find((x) => x.id === id);
        if (!p || !confirm(`¿Eliminar "${p.nombre}"? Los pedidos antiguos conservarán su nombre y precio.`)) return;
        try {
            await this.api.eliminarProducto(id);
            this.productos = this.productos.filter((x) => x.id !== id);   // sin recargar: se quita de la lista local
            this.pintarProductos();
            this.alerta("Producto eliminado.");
        } catch (err) {
            this.alerta(err.message, "danger");
        }
    }

    // ---------- PEDIDOS ----------

    async cargarPedidos() {
        const [peds, prods] = await Promise.all([
            this.api.pedidos(),
            this.productos.length ? Promise.resolve(null) : this.api.productos(),
        ]);
        this.pedidos = peds.map((p) => new Pedido(p));
        if (prods) this.productos = prods.map((p) => new Producto(p));
        this.pintarPedidos();
    }

    filtrosPedidos() {
        return {
            id: this.$("#f-ped-id").value, cliente: this.$("#f-ped-cliente").value,
            estado: this.$("#f-ped-estado").value,
            min: this.$("#f-ped-min").value, max: this.$("#f-ped-max").value,
        };
    }

    pintarPedidos() {
        const orden = ORDEN_PEDIDOS[this.$("#orden-pedidos").value] ?? ORDEN_PEDIDOS["id-desc"];
        const f = this.filtrosPedidos();
        const lista = this.pedidos.filter((p) => p.coincide(f)).sort(orden);

        const validos = lista.filter((p) => p.estado !== "cancelado");
        const ingresos = validos.reduce((s, p) => s + p.total, 0);
        this.$("#resumen-pedidos").innerHTML =
            `<span class="badge text-bg-dark border">${lista.length} de ${this.pedidos.length} pedidos</span>
             <span class="badge text-bg-dark border">Ingresos (sin cancelados) ${eur(ingresos)}</span>
             <span class="badge text-bg-dark border">Ticket medio ${eur(validos.length ? ingresos / validos.length : 0)}</span>`;

        this.$("#tabla-pedidos").innerHTML = lista.length
            ? lista.map((p) => `
                <tr>
                    <td>#${p.id}</td>
                    <td>${esc(p.usuario)}<div class="small text-secondary">${esc(p.email)}</div></td>
                    <td class="text-nowrap">${esc(fecha(p.fecha))}</td>
                    <td><span class="badge text-bg-${COLOR_ESTADO[p.estado] ?? "secondary"}">${esc(p.estado)}</span></td>
                    <td class="text-end fw-semibold">${eur(p.total)}</td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-light" data-accion="pedido-abrir" data-id="${p.id}">Ver / editar</button></td>
                </tr>`).join("")
            : `<tr><td colspan="6" class="text-center text-secondary py-4">Ningún pedido coincide con los filtros.</td></tr>`;
    }

    async abrirPedido(id) {
        try {
            this.pedidoAbierto = new Pedido(await this.api.pedido(id));
            this.pintarPedidoAbierto();
            this.modalPedido.show();
        } catch (err) {
            this.alerta(err.message, "danger");
        }
    }

    pintarPedidoAbierto() {
        const p = this.pedidoAbierto;
        this.$("#modal-pedido-titulo").textContent = `Pedido #${p.id} · ${p.usuario}`;
        this.$("#pedido-meta").innerHTML =
            `${esc(fecha(p.fecha))} · ${esc(p.metodo_pago)} · Subtotal ${eur(p.subtotal)} · Descuento ${eur(p.descuento)} · <strong>Total ${eur(p.total)}</strong>`;

        const opts = (lista, actual) => lista.map((v) => `<option ${v === actual ? "selected" : ""}>${v}</option>`).join("");
        this.$("#e-estado").innerHTML = opts(ESTADOS, p.estado);
        this.$("#e-pago").innerHTML = opts(ESTADOS_PAGO, p.estado_pago);
        this.$("#e-total").value = p.total.toFixed(2);

        this.$("#tabla-lineas").innerHTML = p.lineas.length
            ? p.lineas.map((l) => {
                // Resumen de la personalización: solo lo quitado y lo añadido
                const extra = (l.ingredientes ?? []).filter((i) => i.accion !== "incluido")
                    .map((i) => `${i.accion === "quitado" ? "sin" : "+"} ${esc(i.nombre_ingrediente)}`).join(", ");
                return `<tr>
                    <td>${esc(l.nombre_producto)}${extra ? `<div class="small text-secondary">${extra}</div>` : ""}</td>
                    <td class="text-center">${l.cantidad}</td>
                    <td class="text-end">${eur(l.precio_unitario)}</td>
                    <td class="text-end">${eur(l.subtotal)}</td>
                    <td class="text-end"><button class="btn btn-sm btn-outline-danger" data-accion="linea-quitar" data-id="${l.id}">Quitar</button></td>
                </tr>`;
            }).join("")
            : `<tr><td colspan="5" class="text-center text-secondary py-3">El pedido no tiene productos.</td></tr>`;

        this.$("#l-producto").innerHTML = this.productos
            .map((x) => `<option value="${x.id}">${esc(x.nombre)} (${eur(x.precio)})</option>`).join("");
        this.$("#error-pedido").textContent = "";
    }

    /** Aplica la respuesta del servidor al pedido abierto y refresca la lista sin recargar. */
    async aplicarPedido(datos, mensaje) {
        this.pedidoAbierto = new Pedido(datos);
        this.pedidos = this.pedidos.map((x) => (x.id === this.pedidoAbierto.id ? new Pedido({ ...datos, lineas: [] }) : x));
        this.pintarPedidoAbierto();
        this.pintarPedidos();
        if (mensaje) this.$("#error-pedido").textContent = "";
    }

    async operarPedido(promesa) {
        try {
            await this.aplicarPedido(await promesa, true);
        } catch (err) {
            this.$("#error-pedido").textContent = err.message;
        }
    }

    guardarEstado(e) {
        e.preventDefault();
        return this.operarPedido(this.api.actualizarPedido(this.pedidoAbierto.id,
            { estado: this.$("#e-estado").value, estado_pago: this.$("#e-pago").value }));
    }

    guardarPrecio(e) {
        e.preventDefault();
        return this.operarPedido(this.api.actualizarPedido(this.pedidoAbierto.id, { total: this.$("#e-total").value }));
    }

    anadirLinea(e) {
        e.preventDefault();
        return this.operarPedido(this.api.anadirLinea(this.pedidoAbierto.id,
            Number(this.$("#l-producto").value), Number(this.$("#l-cantidad").value)));
    }

    quitarLinea(lineaId) {
        if (!confirm("¿Quitar este producto del pedido?")) return;
        return this.operarPedido(this.api.quitarLinea(this.pedidoAbierto.id, lineaId));
    }

    // ---------- USUARIOS ----------

    async cargarUsuarios() {
        this.usuarios = (await this.api.usuarios()).map((u) => new Usuario(u));
        this.$("#tabla-usuarios").innerHTML = this.usuarios.map((u) => `
            <tr>
                <td>${u.id}</td>
                <td>${esc(u.nombre)}<div class="small text-secondary">${esc(u.email)}</div></td>
                <td><span class="badge text-bg-${u.rol === "admin" ? "warning" : "secondary"}">${esc(u.rol)}</span></td>
                <td class="text-center">${u.num_pedidos}</td>
                <td class="text-end">${eur(u.gastado)}</td>
                <td class="text-end"><button class="btn btn-sm btn-outline-light" data-accion="usuario-historial" data-id="${u.id}">Ver pedidos</button></td>
            </tr>`).join("");
    }

    async verHistorial(id) {
        try {
            const r = await this.api.usuarioPedidos(id);
            const pedidos = r.pedidos.map((p) => new Pedido(p));
            this.$("#historial-titulo").textContent = `Historial de ${r.usuario.nombre}`;
            this.$("#tabla-historial").innerHTML = pedidos.length
                ? pedidos.map((p) => `
                    <tr>
                        <td>#${p.id}</td>
                        <td class="text-nowrap">${esc(fecha(p.fecha))}</td>
                        <td><span class="badge text-bg-${COLOR_ESTADO[p.estado] ?? "secondary"}">${esc(p.estado)}</span></td>
                        <td class="text-end">${eur(p.total)}</td>
                        <td class="text-end"><button class="btn btn-sm btn-outline-light" data-accion="pedido-abrir" data-id="${p.id}">Ver</button></td>
                    </tr>`).join("")
                : `<tr><td colspan="5" class="text-center text-secondary py-3">Este usuario todavía no tiene pedidos.</td></tr>`;
            this.$("#historial").classList.remove("d-none");
            this.$("#historial").scrollIntoView({ behavior: "smooth" });
            if (!this.productos.length) this.productos = (await this.api.productos()).map((p) => new Producto(p));
        } catch (err) {
            this.alerta(err.message, "danger");
        }
    }
}