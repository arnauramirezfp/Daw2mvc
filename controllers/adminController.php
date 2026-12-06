<?php

include_once("models/ProductoDAO.php");
include_once("models/CategoriaDAO.php");
include_once("models/UsuarioDAO.php");
include_once("models/AdminDAO.php");

class adminController
{
    /** Página del panel: solo el "cascarón" HTML. El login y los datos van por la API (fetch). */
    public function index()
    {
        $fullWidth = true;
        $view = "views/admin/index.php";
        include_once 'views/main.php';
    }

    /**
     * API JSON. Se elige la operación con ?funcion=... y el método HTTP.
     *   POST login                    -> token firmado (solo si el usuario es admin)
     *   GET  me                       -> admin autenticado
     *   GET/POST/PUT/DELETE producto(s), GET categorias
     *   GET  pedidos | pedido&id | PUT pedido&id | POST linea | DELETE linea
     *   GET  usuarios | usuario_pedidos&id
     * Todo salvo "todos" (catálogo público) y "login" exige "Authorization: Bearer <token>"
     * y el servidor comprueba EN LA BD que el usuario sigue existiendo y tiene rol admin.
     */
    public function api()
    {
        $metodo = $_SERVER["REQUEST_METHOD"];
        $funcion = $_GET['funcion'] ?? '';

        try {
            if ($metodo === "GET" && $funcion === "todos") {
                echo json_encode(ProductoDAO::getAllJson(), JSON_UNESCAPED_UNICODE);
                exit;
            }

            if ($metodo === "POST" && $funcion === "login") {
                $this->login();
            }

            $admin = $this->exigirAdmin();
            $id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

            switch ($metodo . ' ' . $funcion) {
                case 'GET me':
                    $this->json(['id' => $admin->getId(), 'nombre' => $admin->getNombre(), 'email' => $admin->getEmail(), 'rol' => $admin->getRol()]);

                case 'GET productos':
                    $this->json(AdminDAO::productos());
                case 'GET categorias':
                    $this->json(AdminDAO::categorias());
                case 'POST producto':
                    $d = $this->datosProducto($this->cuerpo());
                    $nuevo = AdminDAO::productoGuardar(null, $d['nombre'], $d['categoria_id'], $d['descripcion'], $d['precio'], $d['activo']);
                    $this->json(['ok' => true, 'id' => $nuevo], 201);
                case 'PUT producto':
                    $this->exigirId($id);
                    $d = $this->datosProducto($this->cuerpo());
                    if (ProductoDAO::getById($id) === null) {
                        $this->error(404, 'Producto no encontrado');
                    }
                    AdminDAO::productoGuardar($id, $d['nombre'], $d['categoria_id'], $d['descripcion'], $d['precio'], $d['activo']);
                    $this->json(['ok' => true, 'id' => $id]);
                case 'DELETE producto':
                    $this->exigirId($id);
                    if (AdminDAO::productoEliminar($id) === 0) {
                        $this->error(404, 'Producto no encontrado');
                    }
                    $this->json(['ok' => true]);

                case 'GET pedidos':
                    $this->json(AdminDAO::pedidos());
                case 'GET pedido':
                    $this->exigirId($id);
                    $this->json($this->pedidoOError($id));
                case 'PUT pedido':
                    $this->exigirId($id);
                    $this->pedidoOError($id);
                    $this->actualizarPedido($id, $this->cuerpo());
                    $this->json(AdminDAO::pedido($id));
                case 'POST linea':
                    $c = $this->cuerpo();
                    $pedidoId = (int) ($c['pedido_id'] ?? 0);
                    $productoId = (int) ($c['producto_id'] ?? 0);
                    $cantidad = (int) ($c['cantidad'] ?? 1);
                    if ($cantidad < 1 || $cantidad > 50) {
                        $this->error(422, 'La cantidad debe estar entre 1 y 50');
                    }
                    $this->pedidoOError($pedidoId);
                    if (!AdminDAO::lineaAnadir($pedidoId, $productoId, $cantidad)) {
                        $this->error(404, 'Producto no encontrado');
                    }
                    $this->json(AdminDAO::pedido($pedidoId), 201);
                case 'DELETE linea':
                    $pedidoId = (int) ($_GET['pedido_id'] ?? 0);
                    $this->exigirId($id);
                    $this->pedidoOError($pedidoId);
                    if (!AdminDAO::lineaQuitar($pedidoId, $id)) {
                        $this->error(404, 'Línea no encontrada en ese pedido');
                    }
                    $this->json(AdminDAO::pedido($pedidoId));

                case 'GET usuarios':
                    $this->json(AdminDAO::usuarios());
                case 'GET usuario_pedidos':
                    $this->exigirId($id);
                    $u = AdminDAO::usuarioExiste($id);
                    if ($u === null) {
                        $this->error(404, 'Usuario no encontrado');
                    }
                    $this->json(['usuario' => $u, 'pedidos' => AdminDAO::pedidosDeUsuario($id)]);
            }

            $this->error(400, 'Petición no soportada');
        } catch (mysqli_sql_exception $e) {
            // Claves foráneas, CHECK, etc.: mensaje genérico, el detalle va al log del servidor
            error_log('API admin: ' . $e->getMessage());
            $this->error(409, 'La base de datos rechazó la operación (¿datos relacionados o no válidos?)');
        }
    }

    // ---------- Autenticación ----------

    private function login()
    {
        $c = $this->cuerpo();
        $email = is_string($c['email'] ?? null) ? trim($c['email']) : '';
        $password = is_string($c['password'] ?? null) ? $c['password'] : '';

        $usuario = ($email !== '' && $password !== '') ? UsuarioDAO::login($email, $password) : null;
        // Mismo mensaje y código para "no existe", "contraseña mala" y "no es admin": no se revela nada
        if ($usuario === null || $usuario->getRol() !== 'admin') {
            $this->error(401, 'Credenciales no válidas');
        }

        $this->json([
            'token' => ApiToken::crear($usuario->getId()),
            'expira_en' => api_token_ttl,
            'usuario' => ['id' => $usuario->getId(), 'nombre' => $usuario->getNombre(), 'email' => $usuario->getEmail(), 'rol' => $usuario->getRol()],
        ]);
    }

    /** Valida el token y vuelve a leer el usuario en la BD: el rol sale de ahí, nunca del cliente. */
    private function exigirAdmin()
    {
        $uid = ApiToken::verificar(ApiToken::deCabecera());
        if ($uid === null) {
            $this->error(401, 'Sesión no válida o caducada');
        }
        $usuario = UsuarioDAO::getById($uid);
        if ($usuario === null) {
            $this->error(401, 'Sesión no válida o caducada');
        }
        if ($usuario->getRol() !== 'admin') {
            $this->error(403, 'Se necesita rol de administrador');
        }
        return $usuario;
    }

    // ---------- Validación ----------

    private function datosProducto(array $c)
    {
        $nombre = is_string($c['nombre'] ?? null) ? trim($c['nombre']) : '';
        $descripcion = is_string($c['descripcion'] ?? null) ? trim($c['descripcion']) : '';
        $categoriaId = (int) ($c['categoria_id'] ?? 0);
        $precio = $c['precio'] ?? null;

        if ($nombre === '' || mb_strlen($nombre) > 150) {
            $this->error(422, 'El nombre es obligatorio (máx. 150 caracteres)');
        }
        if (!is_numeric($precio) || $precio < 0 || $precio > 99999) {
            $this->error(422, 'El precio debe ser un número entre 0 y 99999');
        }
        if ($categoriaId < 1) {
            $this->error(422, 'Elige una categoría');
        }

        return [
            'nombre' => $nombre,
            'descripcion' => $descripcion,
            'categoria_id' => $categoriaId,
            'precio' => round((float) $precio, 2),
            'activo' => !empty($c['activo']) ? 1 : 0,
        ];
    }

    private function actualizarPedido($id, array $c)
    {
        $estado = null;
        $estadoPago = null;
        $total = null;

        if (array_key_exists('estado', $c)) {
            if (!in_array($c['estado'], AdminDAO::ESTADOS, true)) {
                $this->error(422, 'Estado no válido');
            }
            $estado = $c['estado'];
        }
        if (array_key_exists('estado_pago', $c)) {
            if (!in_array($c['estado_pago'], AdminDAO::ESTADOS_PAGO, true)) {
                $this->error(422, 'Estado de pago no válido');
            }
            $estadoPago = $c['estado_pago'];
        }
        if (array_key_exists('total', $c)) {
            if (!is_numeric($c['total']) || $c['total'] < 0 || $c['total'] > 99999) {
                $this->error(422, 'El precio final debe ser un número entre 0 y 99999');
            }
            $total = round((float) $c['total'], 2);
        }

        AdminDAO::pedidoActualizar($id, $estado, $estadoPago, $total);
    }

    // ---------- Utilidades ----------

    private function pedidoOError($id)
    {
        $p = $id > 0 ? AdminDAO::pedido($id) : null;
        if ($p === null) {
            $this->error(404, 'Pedido no encontrado');
        }
        return $p;
    }

    private function exigirId($id)
    {
        if ($id < 1) {
            $this->error(400, 'Falta el parámetro id');
        }
    }

    private function cuerpo()
    {
        $datos = json_decode(file_get_contents('php://input'), true);
        if (!is_array($datos)) {
            $this->error(400, 'El cuerpo debe ser JSON');
        }
        return $datos;
    }

    private function json($datos, $codigo = 200)
    {
        http_response_code($codigo);
        echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_PRESERVE_ZERO_FRACTION);
        exit;
    }

    private function error($codigo, $mensaje)
    {
        $this->json(['error' => $mensaje], $codigo);
    }
}