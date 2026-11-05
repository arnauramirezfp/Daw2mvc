<?php

include_once("models/UsuarioDAO.php");
include_once("models/Usuario.php");

class usuarioController
{
    public function index()
    {
        $usuarios = UsuarioDAO::getAll();
        $view = "views/usuarios/listado.php";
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
        $nombre = isset($_POST['email']) ? trim($_POST['email']) : '';
        $nombre = isset($_POST['password']) ? trim($_POST['password']) : '';
        $nombre = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
        $nombre = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
        $nombre = isset($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : '';
        $nombre = isset($_POST['rol']) ? trim($_POST['rol']) : '';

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
