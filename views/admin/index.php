<?php /* Panel de administración (SPA). Esta vista solo contiene el HTML; los datos llegan por fetch() desde assets/js/admin/ */ ?>
<div id="admin-app" class="container-xl py-4">

    <div id="alerta"></div>

    <!-- LOGIN (se muestra si no hay token en sessionStorage) -->
    <section id="vista-login" class="d-none">
        <div class="row justify-content-center">
            <div class="col-12 col-sm-8 col-md-6 col-lg-4">
                <div class="cl-card p-4">
                    <h1 class="h4 mb-1">Panel de administración</h1>
                    <p class="text-secondary small">Acceso solo para administradores.</p>
                    <form id="form-login" autocomplete="off">
                        <div class="mb-3">
                            <label for="login-email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="login-email" name="email" required>
                        </div>
                        <div class="mb-3">
                            <label for="login-password" class="form-label">Contraseña</label>
                            <input type="password" class="form-control" id="login-password" name="password" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Entrar</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- PANEL -->
    <section id="vista-panel" class="d-none">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4">
            <h1 class="h4 mb-0 me-auto">Administración</h1>
            <nav class="nav nav-pills" aria-label="Secciones del panel">
                <button class="nav-link" data-vista="productos" type="button">Productos</button>
                <button class="nav-link" data-vista="pedidos" type="button">Pedidos</button>
                <button class="nav-link" data-vista="usuarios" type="button">Usuarios</button>
            </nav>
            <span class="text-secondary small ms-2"><span id="admin-nombre"></span></span>
            <button id="btn-logout" class="btn btn-sm btn-outline-light" type="button">Cerrar sesión</button>
        </div>

        <!-- PRODUCTOS -->
        <div id="vista-productos" class="vista d-none">
            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <h2 class="h5 mb-0 me-auto">Productos</h2>
                <button class="btn btn-primary btn-sm" data-accion="producto-nuevo" type="button">+ Nuevo producto</button>
            </div>

            <form id="filtros-productos" class="row g-2 mb-3" onsubmit="return false">
                <div class="col-6 col-md-2"><input id="f-prod-id" type="number" min="1" class="form-control form-control-sm" placeholder="ID"></div>
                <div class="col-6 col-md-3"><input id="f-prod-nombre" type="search" class="form-control form-control-sm" placeholder="Nombre"></div>
                <div class="col-12 col-md-3"><select id="f-prod-categoria" class="form-select form-select-sm"></select></div>
                <div class="col-6 col-md-2"><input id="f-prod-min" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="Precio mín."></div>
                <div class="col-6 col-md-2"><input id="f-prod-max" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="Precio máx."></div>
                <div class="col-8 col-md-4">
                    <select id="orden-productos" class="form-select form-select-sm" aria-label="Ordenar productos">
                        <option value="id-asc">Orden: ID ↑</option>
                        <option value="nombre-asc">Nombre A-Z</option>
                        <option value="nombre-desc">Nombre Z-A</option>
                        <option value="precio-asc">Precio ↑</option>
                        <option value="precio-desc">Precio ↓</option>
                    </select>
                </div>
                <div class="col-4 col-md-2"><button type="button" class="btn btn-sm btn-outline-light w-100" data-accion="filtros-productos-limpiar">Limpiar</button></div>
            </form>

            <div id="resumen-productos" class="d-flex flex-wrap gap-2 mb-2"></div>
            <div class="table-responsive cl-card">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead><tr><th>ID</th><th>Producto</th><th>Categoría</th><th class="text-end">Precio</th><th>Estado</th><th></th></tr></thead>
                    <tbody id="tabla-productos"></tbody>
                </table>
            </div>
        </div>

        <!-- PEDIDOS -->
        <div id="vista-pedidos" class="vista d-none">
            <h2 class="h5 mb-3">Pedidos</h2>

            <form id="filtros-pedidos" class="row g-2 mb-3" onsubmit="return false">
                <div class="col-6 col-md-2"><input id="f-ped-id" type="number" min="1" class="form-control form-control-sm" placeholder="ID"></div>
                <div class="col-6 col-md-3"><input id="f-ped-cliente" type="search" class="form-control form-control-sm" placeholder="Cliente o email"></div>
                <div class="col-12 col-md-3">
                    <select id="f-ped-estado" class="form-select form-select-sm">
                        <option value="">Todos los estados</option>
                        <option>pendiente</option><option>confirmado</option><option>preparando</option>
                        <option>enviado</option><option>entregado</option><option>cancelado</option>
                    </select>
                </div>
                <div class="col-6 col-md-2"><input id="f-ped-min" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="Total mín."></div>
                <div class="col-6 col-md-2"><input id="f-ped-max" type="number" min="0" step="0.01" class="form-control form-control-sm" placeholder="Total máx."></div>
                <div class="col-8 col-md-4">
                    <select id="orden-pedidos" class="form-select form-select-sm" aria-label="Ordenar pedidos">
                        <option value="id-desc">Orden: más recientes</option>
                        <option value="id-asc">Más antiguos</option>
                        <option value="total-desc">Total ↓</option>
                        <option value="total-asc">Total ↑</option>
                        <option value="cliente-asc">Cliente A-Z</option>
                    </select>
                </div>
                <div class="col-4 col-md-2"><button type="button" class="btn btn-sm btn-outline-light w-100" data-accion="filtros-pedidos-limpiar">Limpiar</button></div>
            </form>

            <div id="resumen-pedidos" class="d-flex flex-wrap gap-2 mb-2"></div>
            <div class="table-responsive cl-card">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead><tr><th>Pedido</th><th>Cliente</th><th>Fecha</th><th>Estado</th><th class="text-end">Total</th><th></th></tr></thead>
                    <tbody id="tabla-pedidos"></tbody>
                </table>
            </div>
        </div>

        <!-- USUARIOS -->
        <div id="vista-usuarios" class="vista d-none">
            <div class="d-flex align-items-center mb-3">
                <h2 class="h5 mb-0 me-auto">Usuarios</h2>
                <button class="btn btn-sm btn-outline-light" data-accion="preferencias-borrar" type="button">Restablecer preferencias del panel</button>
            </div>
            <div class="table-responsive cl-card mb-4">
                <table class="table table-dark table-hover align-middle mb-0">
                    <thead><tr><th>ID</th><th>Usuario</th><th>Rol</th><th class="text-center">Pedidos</th><th class="text-end">Gastado</th><th></th></tr></thead>
                    <tbody id="tabla-usuarios"></tbody>
                </table>
            </div>

            <div id="historial" class="d-none">
                <h3 id="historial-titulo" class="h6"></h3>
                <div class="table-responsive cl-card">
                    <table class="table table-dark align-middle mb-0">
                        <thead><tr><th>Pedido</th><th>Fecha</th><th>Estado</th><th class="text-end">Total</th><th></th></tr></thead>
                        <tbody id="tabla-historial"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- MODAL PRODUCTO (crear / editar) -->
    <div class="modal fade" id="modal-producto" tabindex="-1" aria-labelledby="modal-producto-titulo" aria-hidden="true">
        <div class="modal-dialog">
            <form id="form-producto" class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="modal-producto-titulo">Producto</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id">
                    <div class="mb-3"><label class="form-label" for="p-nombre">Nombre</label>
                        <input id="p-nombre" name="nombre" class="form-control" maxlength="150" required></div>
                    <div class="row">
                        <div class="col-7 mb-3"><label class="form-label" for="p-categoria">Categoría</label>
                            <select id="p-categoria" name="categoria_id" class="form-select" required></select></div>
                        <div class="col-5 mb-3"><label class="form-label" for="p-precio">Precio (€)</label>
                            <input id="p-precio" name="precio" type="number" min="0" step="0.01" class="form-control" required></div>
                    </div>
                    <div class="mb-3"><label class="form-label" for="p-descripcion">Descripción</label>
                        <textarea id="p-descripcion" name="descripcion" rows="3" class="form-control"></textarea></div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="p-activo" name="activo" checked>
                        <label class="form-check-label" for="p-activo">Visible en la carta</label>
                    </div>
                    <div id="error-producto" class="text-danger small mt-2" role="alert"></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" class="btn btn-primary">Guardar</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL PEDIDO (detalle y edición) -->
    <div class="modal fade" id="modal-pedido" tabindex="-1" aria-labelledby="modal-pedido-titulo" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <h2 class="modal-title h5" id="modal-pedido-titulo">Pedido</h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
                </div>
                <div class="modal-body">
                    <p id="pedido-meta" class="text-secondary small"></p>

                    <form id="form-estado" class="row g-2 align-items-end mb-3">
                        <div class="col-6 col-md-4"><label class="form-label small" for="e-estado">Estado del pedido</label>
                            <select id="e-estado" class="form-select form-select-sm"></select></div>
                        <div class="col-6 col-md-4"><label class="form-label small" for="e-pago">Estado del pago</label>
                            <select id="e-pago" class="form-select form-select-sm"></select></div>
                        <div class="col-12 col-md-4"><button class="btn btn-sm btn-primary w-100" type="submit">Guardar estados</button></div>
                    </form>

                    <div class="table-responsive mb-3">
                        <table class="table table-dark table-sm align-middle mb-0">
                            <thead><tr><th>Producto</th><th class="text-center">Cant.</th><th class="text-end">Unidad</th><th class="text-end">Subtotal</th><th></th></tr></thead>
                            <tbody id="tabla-lineas"></tbody>
                        </table>
                    </div>

                    <form id="form-linea" class="row g-2 align-items-end mb-3">
                        <div class="col-12 col-md-6"><label class="form-label small" for="l-producto">Añadir producto</label>
                            <select id="l-producto" class="form-select form-select-sm"></select></div>
                        <div class="col-6 col-md-3"><label class="form-label small" for="l-cantidad">Cantidad</label>
                            <input id="l-cantidad" type="number" min="1" max="50" value="1" class="form-control form-control-sm"></div>
                        <div class="col-6 col-md-3"><button class="btn btn-sm btn-outline-light w-100" type="submit">Añadir</button></div>
                    </form>

                    <form id="form-precio" class="row g-2 align-items-end">
                        <div class="col-8 col-md-4"><label class="form-label small" for="e-total">Precio final (€)</label>
                            <input id="e-total" type="number" min="0" step="0.01" class="form-control form-control-sm" required></div>
                        <div class="col-4 col-md-3"><button class="btn btn-sm btn-outline-light w-100" type="submit">Aplicar</button></div>
                        <div class="col-12 small text-secondary">Al añadir o quitar productos el total se recalcula (subtotal − descuento) y se pierde el precio manual.</div>
                    </form>
                    <div id="error-pedido" class="text-danger small mt-2" role="alert"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script type="module" src="assets/js/admin/main.js"></script>