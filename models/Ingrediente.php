<?php

class Ingrediente
{
    // Los nombres deben coincidir con las columnas de la tabla ingredientes
    protected $id;
    protected $nombre;
    protected $precio_extra;
    protected $activo;

    public function getId()
    {
        return $this->id;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    /** Lo que cuesta añadir este ingrediente a un producto. */
    public function getPrecioExtra()
    {
        return $this->precio_extra;
    }

    public function getActivo()
    {
        return $this->activo;
    }
}