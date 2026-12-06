<?php

class Pedido
{
    protected $id;
    protected $usuario_id;
    protected $estado;
    protected $fecha_pedido;
    protected $subtotal;
    protected $descuento;
    protected $total;
    protected $metodo_pago;
    protected $estado_pago;

    public function __construct($usuario_id = null, $subtotal = null, $total = null)
    {
        if ($usuario_id !== null) {
            $this->usuario_id = $usuario_id;
        }
        if ($subtotal !== null) {
            $this->subtotal = $subtotal;
        }
        if ($total !== null) {
            $this->total = $total;
        }
    }

    public function getId()
    {
        return $this->id;
    }

    public function getUsuarioId()
    {
        return $this->usuario_id;
    }

    public function getEstado()
    {
        return $this->estado;
    }

    public function getFechaPedido()
    {
        return $this->fecha_pedido;
    }

    public function getSubtotal()
    {
        return $this->subtotal;
    }

    public function getDescuento()
    {
        return $this->descuento;
    }

    public function getTotal()
    {
        return $this->total;
    }

    public function getMetodoPago()
    {
        return $this->metodo_pago;
    }

    public function getEstadoPago()
    {
        return $this->estado_pago;
    }
}