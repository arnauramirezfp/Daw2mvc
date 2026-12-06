<?php
include_once("config/dataBase.php");
include_once("models/Categoria.php");

class CategoriaDAO
{
    public static function getAll()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM categorias");
        $stmt->execute();
        $result = $stmt->get_result();

        $categorias = [];
        while ($categoria = $result->fetch_object("Categoria")) {
            $categorias[] = $categoria;
        }

        $stmt->close();
        $con->close();

        return $categorias;
    }

    public static function getById($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM categorias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $categoria = $result->fetch_object("Categoria");

        $stmt->close();
        $con->close();

        return $categoria ?: null;
    }

    public static function store($categoria)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO categorias (nombre, descripcion) VALUES ( ?, ?)");

        $nombre = $categoria->getNombre();
        $descripcion = $categoria->getDescripcion();

        $stmt->bind_param("ss", $nombre, $descripcion);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }

    public static function destroy($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM categorias WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }
}
