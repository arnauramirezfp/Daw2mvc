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
        $email = isset($_POST['email']) ? trim($_POST['email']) : '';
        $password = isset($_POST['password']) ? trim($_POST['password']) : '';
        $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : '';
        $direccion = isset($_POST['direccion']) ? trim($_POST['direccion']) : '';
        $fechaNacimiento = isset($_POST['fecha_nacimiento']) ? trim($_POST['fecha_nacimiento']) : '';
        $rol = isset($_POST['rol']) ? trim($_POST['rol']) : '';

        if ($nombre === '' || $email === '' || $password === '' || $telefono === '' || $direccion === '' || $fechaNacimiento === '' || $rol === '') {
            header('Location:?controller=usuario&action=create');
            exit;
        }

        $usuario = new Usuario($nombre, $email, $password, $telefono, $direccion, $fechaNacimiento, $rol);
        UsuarioDAO::store($usuario);

        header('Location:?controller=usuario');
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
