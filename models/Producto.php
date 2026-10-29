<?php

include_once("models/ProductoAbstracto.php");

class Producto extends ProductoAbstracto
{
    public function __construct($nombre = null, $talla = null, $precio = null)
    {
        parent::__construct($nombre, $precio);
    }
}
