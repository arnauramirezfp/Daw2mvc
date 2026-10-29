<?php

include_once("models/CategoriaDAO.php");
include_once("models/Categoria.php");

class categoriaController
{
    public function index()
    {
        $categorias = CategoriaDAO::getAll();
        $view = "views/categorias/listado.php";
        include_once 'views/main.php';
    }

    public function create()
    {
        $view = "views/categorias/create.php";
        include_once 'views/main.php';
    }

    public function store()
    {
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $descripcion = isset($_POST['descripcion']) ? $_POST['descripcion'] : '';

        if ($nombre === '' || $categoria_id === '') {
            header('Location:?controller=categoria&action=create');
            exit;
        }

        $producto = new Categoria($nombre, $descripcion);
        CategoriaDAO::store($categoria);

        header('Location:?controller=categoria');
        exit;
    }

    public function destroy()
    {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=producto');
            exit;
        }

        ProductoDAO::destroy((int) $_GET['id']);
        header('Location:?controller=producto');
        exit;
    }

    public function show()
    {
        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=producto');
            exit;
        }

        $producto = ProductoDAO::getById((int) $_GET['id']);
        if ($producto === null) {
            header('Location:?controller=producto');
            exit;
        }

        $view = "views/productos/show.php";
        include_once 'views/main.php';
    }
}
