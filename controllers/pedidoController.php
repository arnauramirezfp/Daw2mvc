<?php

include_once("models/PedidoDAO.php");
include_once("models/UsuarioDAO.php");
include_once("models/OfertaDAO.php");
include_once("helpers/Promociones.php");

/**
 * Checkout y pedidos. TODAS las acciones exigen sesión iniciada.
 * Los importes se recalculan siempre en el servidor a partir de la BD.
 */
class pedidoController
{
    private const IVA = 0.10; // IVA de restauración (los precios ya lo incluyen)

    private const METODOS_PAGO = [
        'tarjeta' => ['etiqueta' => 'Tarjeta (pago simulado)', 'guardar' => 'tarjeta (simulado)', 'estado_pago' => 'pagado'],
        'efectivo' => ['etiqueta' => 'Efectivo al recibir el pedido', 'guardar' => 'efectivo', 'estado_pago' => 'pendiente'],
    ];

    /** Pantalla de checkout: resumen de la compra, impuestos y método de pago. */
    public function checkout()
    {
        Auth::requireLogin('Debes iniciar sesión para finalizar la compra.');

        $resumen = $this->resumen();
        if ($resumen === null) {
            Auth::flash('Tu carrito está vacío.', 'error');
            header('Location:?controller=carrito');
            exit;
        }

        extract($resumen);
        $metodos = self::METODOS_PAGO;
        $usuario = UsuarioDAO::getById(Auth::id());

        $view = "views/pedidos/checkout.php";
        include_once 'views/main.php';
    }

    /** Confirma el pedido: lo guarda con sus líneas e ingredientes y vacía el carrito. */
    public function confirmar()
    {
        Auth::requireLogin('Debes iniciar sesión para finalizar la compra.', 'controller=pedido&action=checkout');

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location:?controller=pedido&action=checkout');
            exit;
        }

        $metodo = $_POST['metodo_pago'] ?? '';
        if (!isset(self::METODOS_PAGO[$metodo])) {
            Auth::flash('Elige un método de pago válido.', 'error');
            header('Location:?controller=pedido&action=checkout');
            exit;
        }

        $resumen = $this->resumen();
        if ($resumen === null) {
            Auth::flash('Tu carrito está vacío.', 'error');
            header('Location:?controller=carrito');
            exit;
        }

        $pago = self::METODOS_PAGO[$metodo];
        $pedidoId = PedidoDAO::crear(
            Auth::id(),
            $resumen['lineas'],
            $resumen['subtotal'],
            $resumen['descuento'],
            $resumen['total'],
            $pago['guardar'],
            $pago['estado_pago'],
            'confirmado'
        );

        Carrito::vaciar(); // solo se vacía si el pedido se guardó correctamente

        Auth::flash('¡Pedido realizado correctamente!', 'ok');
        header('Location:?controller=pedido&action=ver&id=' . $pedidoId);
        exit;
    }

    /** Historial: solo los pedidos del usuario con sesión. */
    public function historial()
    {
        Auth::requireLogin();

        $pedidos = PedidoDAO::getByUsuario(Auth::id());

        $view = "views/pedidos/historial.php";
        include_once 'views/main.php';
    }

    /** Detalle de un pedido. Si el pedido es de otro usuario, responde como si no existiera. */
    public function ver()
    {
        Auth::requireLogin();

        $id = $_GET['id'] ?? '';
        $pedido = ctype_digit((string) $id) ? PedidoDAO::getByIdDeUsuario((int) $id, Auth::id()) : null;
        if ($pedido === null) {
            showError(404, 'No existe ese pedido.');
        }

        $this->mostrar($pedido);
    }

    /** Al volver a entrar, el usuario puede consultar su último pedido. */
    public function ultimo()
    {
        Auth::requireLogin();

        $pedido = PedidoDAO::getUltimoByUsuario(Auth::id());
        if ($pedido === null) {
            Auth::flash('Todavía no has hecho ningún pedido.', 'info');
            header('Location:?controller=home&action=carta');
            exit;
        }

        $this->mostrar($pedido);
    }

    /** El cliente puede cancelar su pedido mientras no esté en preparación. */
    public function cancelar()
    {
        Auth::requireLogin();

        $id = $_POST['id'] ?? '';
        $pedido = ($_SERVER['REQUEST_METHOD'] === 'POST' && ctype_digit((string) $id))
            ? PedidoDAO::getByIdDeUsuario((int) $id, Auth::id())
            : null;

        if ($pedido === null) {
            showError(404, 'No existe ese pedido.');
        }

        if (in_array($pedido->getEstado(), ['pendiente', 'confirmado'], true)) {
            PedidoDAO::actualizarEstado((int) $pedido->getId(), 'cancelado');
            Auth::flash('Pedido cancelado.', 'ok');
        } else {
            Auth::flash('Este pedido ya no se puede cancelar.', 'error');
        }

        header('Location:?controller=pedido&action=ver&id=' . (int) $pedido->getId());
        exit;
    }

    private function mostrar($pedido)
    {
        $lineas = PedidoDAO::getDetalle((int) $pedido->getId());
        $iva = $this->desglose((float) $pedido->getTotal());

        $view = "views/pedidos/ver.php";
        include_once 'views/main.php';
    }

    /** Lineas, subtotal, descuentos, impuestos y total; null si el carrito está vacío. */
    private function resumen()
    {
        $lineas = Carrito::lineas();
        if (empty($lineas)) {
            return null;
        }

        $subtotal = Carrito::subtotal($lineas);
        $promo = Promociones::calcular($lineas, Carrito::getCodigo());
        $descuento = $promo['descuento'];
        $total = round($subtotal - $descuento, 2);

        return [
            'lineas' => $lineas,
            'subtotal' => $subtotal,
            'promo' => $promo,
            'descuento' => $descuento,
            'total' => $total,
            'iva' => $this->desglose($total),
        ];
    }

    /** El total ya incluye IVA: se separa la base imponible del impuesto. */
    private function desglose($total)
    {
        $base = round($total / (1 + self::IVA), 2);
        return ['porcentaje' => self::IVA * 100, 'base' => $base, 'cuota' => round($total - $base, 2)];
    }
}