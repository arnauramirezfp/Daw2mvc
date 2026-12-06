<?php

include_once("models/ProductoAbstracto.php");

class Producto extends ProductoAbstracto
{
    public function __construct($nombre = null, $categoria_id = null, $descripcion = null, $precio = null)
    {
        parent::__construct($nombre, $categoria_id, $descripcion, $precio);
    }
}
