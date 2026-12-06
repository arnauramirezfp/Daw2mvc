<?php

class Oferta
{
    protected $id;
    protected $nombre;
    protected $descripcion;
    protected $tipo;
    protected $dia_semana;
    protected $valor;
    protected $codigo;
    protected $fecha_inicio;
    protected $fecha_fin;
    protected $activa;

    public function getId()
    {
        return $this->id;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    public function getDescripcion()
    {
        return $this->descripcion;
    }

    public function getDiaSemana()
    {
        return $this->dia_semana;
    }

    public function getTipo()
    {
        return $this->tipo;
    }

    public function getValor()
    {
        return $this->valor;
    }

    public function getCodigo()
    {
        return $this->codigo;
    }

    public function getFechaInicio()
    {
        return $this->fecha_inicio;
    }

    public function getFechaFin()
    {
        return $this->fecha_fin;
    }

    public function getActiva()
    {
        return $this->activa;
    }
}