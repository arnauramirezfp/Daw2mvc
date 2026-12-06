<?php

include_once("models/ProductoDAO.php");
include_once("models/IngredienteDAO.php");
include_once("models/OfertaDAO.php");
include_once("helpers/Promociones.php");

/**
 * Carrito de la compra (en sesión). Cualquiera puede llenarlo; solo se puede
 * FINALIZAR la compra con sesión iniciada (ver pedidoController).
 * Todos los precios se recalculan en cada petición desde la BD.
 */
class carritoController
{
    public function index()
    {
        $lineas = Carrito::lineas();
        $subtotal = Carrito::subtotal($lineas);

        $promo = Promociones::calcular($lineas, Carrito::getCodigo());
        if ($promo['codigo'] === 'invalido') {
            Carrito::quitarCodigo(); // el código ha caducado o ya no existe
            Auth::flash('El código promocional ya no es válido.', 'error');
        }
        $descuento = $promo['descuento'];
        $total = round($subtotal - $descuento, 2);

        $view = "views/carrito/index.php";
        include_once 'views/main.php';
    }

    public function add()
    {
        $this->soloPost();
        $id = $this->idProducto();
        $producto = $id !== null ? ProductoDAO::getById($id) : null;

        if ($producto === null || !(int) $producto->getActivo()) {
            Auth::flash('Producto no válido.', 'error');
            header('Location:?controller=home&action=carta');
            exit;
        }

        // Si el formulario trae "personalizado", un base[] ausente significa "quitar todos"
        $base = isset($_POST['personalizado']) ? ($_POST['base'] ?? []) : null;
        [$quitar, $anadir] = Carrito::ingredientesValidos($id, $base, $_POST['extra'] ?? []);

        Carrito::add($id, $this->cantidad($_POST['cantidad'] ?? 1), $quitar, $anadir);

        Auth::flash('Producto añadido al carrito.', 'ok');
        header('Location:?controller=carrito');
        exit;
    }

    public function update()
    {
        $this->soloPost();
        Carrito::actualizarCantidad($_POST['linea'] ?? '', $this->cantidad($_POST['cantidad'] ?? 1));
        header('Location:?controller=carrito');
        exit;
    }

    public function remove()
    {
        $this->soloPost();
        Carrito::eliminar($_POST['linea'] ?? '');
        header('Location:?controller=carrito');
        exit;
    }

    public function aplicarCodigo()
    {
        $this->soloPost();
        $codigo = trim($_POST['codigo'] ?? '');

        $oferta = $codigo !== '' ? OfertaDAO::getVigenteByCodigo($codigo) : null;
        if ($oferta === null) {
            Auth::flash('Código no válido o caducado.', 'error');
        } else {
            Carrito::setCodigo($oferta->getCodigo());
            Auth::flash('Código ' . $oferta->getCodigo() . ' aplicado.', 'ok');
        }

        header('Location:?controller=carrito');
        exit;
    }

    public function quitarCodigo()
    {
        $this->soloPost();
        Carrito::quitarCodigo();
        header('Location:?controller=carrito');
        exit;
    }

    /** Pantalla para cambiar los ingredientes de una línea del carrito. */
    public function editar()
    {
        $clave = $_GET['linea'] ?? '';
        $linea = null;
        foreach (Carrito::lineas() as $l) {
            if ($l['clave'] === $clave) {
                $linea = $l;
            }
        }

        if ($linea === null) {
            header('Location:?controller=carrito');
            exit;
        }

        $producto = $linea['producto'];
        $baseIng = $linea['base'];
        $idsBase = array_map(fn($i) => (int) $i->getId(), $baseIng);
        $extrasDisp = array_values(array_filter(
            IngredienteDAO::getAllActivos(),
            fn($i) => !in_array((int) $i->getId(), $idsBase, true)
        ));
        $quitarSel = array_map(fn($i) => (int) $i->getId(), $linea['quitados']);
        $anadirSel = array_map(fn($i) => (int) $i->getId(), $linea['anadidos']);
        $precioBase = (float) $producto->getPrecio();

        $view = "views/carrito/editar.php";
        include_once 'views/main.php';
    }

    public function reconfigurar()
    {
        $this->soloPost();
        $clave = $_POST['linea'] ?? '';
        $items = Carrito::items();

        if (isset($items[$clave])) {
            $pid = $items[$clave]['producto_id'];
            $base = isset($_POST['personalizado']) ? ($_POST['base'] ?? []) : null;
            [$quitar, $anadir] = Carrito::ingredientesValidos($pid, $base, $_POST['extra'] ?? []);
            Carrito::reconfigurar($clave, $quitar, $anadir);
            Auth::flash('Ingredientes actualizados.', 'ok');
        }

        header('Location:?controller=carrito');
        exit;
    }

    private function soloPost()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location:?controller=carrito');
            exit;
        }
    }

    private function idProducto()
    {
        $id = $_POST['producto_id'] ?? '';
        return ctype_digit((string) $id) ? (int) $id : null;
    }

    private function cantidad($valor)
    {
        return max(1, min(Carrito::MAX_CANTIDAD, (int) $valor));
    }
}