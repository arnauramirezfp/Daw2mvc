<?php

include_once("models/OfertaDAO.php");
include_once("models/ProductoDAO.php");

class ofertaController
{
    /** Muestra las ofertas; las que no tocan hoy (el martes 2x1) salen con el botón desactivado. */
    public function index()
    {
        $hoy = array_map(fn($o) => $o->getId(), OfertaDAO::getVigentes());
        $ofertas = [];
        foreach (OfertaDAO::getActivas() as $oferta) {
            $ofertas[] = [
                'oferta' => $oferta,
                'productos' => OfertaDAO::getProductos($oferta->getId()),
                'hoy' => in_array($oferta->getId(), $hoy),
            ];
        }

        $view = "views/ofertas/index.php";
        include_once 'views/main.php';
    }

    public function add()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location:?controller=oferta');
            exit;
        }

        $id = $_POST['oferta_id'] ?? '';
        $oferta = ctype_digit((string) $id) ? OfertaDAO::getVigenteById((int) $id) : null;

        if ($oferta === null) {
            Auth::flash('Esa oferta ya no está disponible.', 'error');
            header('Location:?controller=oferta');
            exit;
        }

        if ($oferta->getTipo() === 'codigo') {
            Carrito::setCodigo($oferta->getCodigo());
            Auth::flash('Código ' . $oferta->getCodigo() . ' aplicado a tu carrito.', 'ok');
        } else {
            $unidades = $oferta->getTipo() === '2x1' ? 2 : 1;
            foreach (OfertaDAO::getProductos($oferta->getId()) as $producto) {
                Carrito::add((int) $producto->getId(), $unidades, [], []);
            }
            Auth::flash('Oferta «' . $oferta->getNombre() . '» añadida al carrito.', 'ok');
        }

        header('Location:?controller=carrito');
        exit;
    }
}