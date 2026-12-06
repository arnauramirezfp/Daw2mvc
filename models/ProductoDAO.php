<?php
include_once("config/dataBase.php");
include_once("models/Producto.php");

class ProductoDAO
{
    public static function getAll()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos");
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }
    /** Solo los productos visibles en la carta. */
    public static function getAllActivos()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos WHERE activo = 1 ORDER BY id");
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    public static function getAllJson()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos");
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_assoc()) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $producto = $result->fetch_object("Producto");

        $stmt->close();
        $con->close();

        return $producto ?: null;
    }

    public static function store($producto)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO productos (nombre, categoria_id, descripcion, precio) VALUES (?, ?, ?, ?)");

        $nombre = $producto->getNombre();
        $categoria_id = (int) $producto->getCategoriaId();
        $descripcion = $producto->getDescripcion();
        $precio = $producto->getPrecio();

        $stmt->bind_param("sisd", $nombre, $categoria_id, $descripcion, $precio);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function destroy($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }
    public static function getAllByCategory($categoria_id, $numero){

        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT * FROM productos WHERE categoria_id = ? AND activo = 1 LIMIT ?");
        $stmt->bind_param("ii", $categoria_id, $numero);

        $stmt->execute();

        $result = $stmt->get_result();

        $productos = [];

        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }
}