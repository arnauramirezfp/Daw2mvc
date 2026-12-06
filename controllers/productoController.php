<?php

include_once("models/Producto.php");
include_once("models/ProductoDAO.php");
include_once("models/CategoriaDAO.php");
include_once("models/IngredienteDAO.php");

class productoController
{
    // Listado de gestión: solo administrador (la carta pública es home/carta)
    public function index()
    {
        Auth::requireAdmin();
        $productos = ProductoDAO::getAll();
        $view = "views/productos/listado.php";
        include_once 'views/main.php';
    }

    public function create()
    {
        Auth::requireAdmin();
        $categorias = CategoriaDAO::getAll();

        $view = "views/productos/create.php";
        include_once 'views/main.php';
    }

    public function store()
    {
        Auth::requireAdmin();
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $categoria_id = isset($_POST['categoria_id']) ? trim($_POST['categoria_id']) : '';
        $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';
        $precio = isset($_POST['precio']) ? $_POST['precio'] : '';

        if (
            $nombre === '' || mb_strlen($nombre) > 100
            || !ctype_digit($categoria_id) || CategoriaDAO::getById((int) $categoria_id) === null
            || !is_numeric($precio) || $precio < 0 || $precio > 999999.99
        ) {
            Auth::flash('Datos de producto no válidos.', 'error');
            header('Location:?controller=producto&action=create');
            exit;
        }

        $producto = new Producto($nombre, (int) $categoria_id, trim($descripcion), (float) $precio);
        ProductoDAO::store($producto);

        header('Location:?controller=producto');
        exit;
    }

    public function destroy()
    {
        Auth::requireAdmin();

        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=producto');
            exit;
        }

        try {
            ProductoDAO::destroy((int) $_GET['id']);
        } catch (mysqli_sql_exception $e) {
            // FK de detalle_pedido: se conserva el histórico de pedidos
            Auth::flash('No se puede eliminar: el producto aparece en pedidos.', 'error');
        }
        header('Location:?controller=producto');
        exit;
    }

    /** Detalle público del producto, con sus ingredientes (de la BD) para personalizarlo. */
    public function show()
    {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=home&action=carta');
            exit;
        }

        $producto = ProductoDAO::getById((int) $_GET['id']);
        if ($producto === null || (!(int) $producto->getActivo() && !Auth::isAdmin())) {
            Auth::flash('El producto no existe o no está disponible.', 'error');
            header('Location:?controller=home&action=carta');
            exit;
        }

        $baseIng = IngredienteDAO::getByProducto($producto->getId());
        $idsBase = array_map(fn($i) => (int) $i->getId(), $baseIng);
        $extrasDisp = array_values(array_filter(
            IngredienteDAO::getAllActivos(),
            fn($i) => !in_array((int) $i->getId(), $idsBase, true)
        ));
        $categoria = CategoriaDAO::getById((int) $producto->getCategoriaId());
        $precioBase = (float) $producto->getPrecio();

        $view = "views/productos/show.php";
        include_once 'views/main.php';
    }
}