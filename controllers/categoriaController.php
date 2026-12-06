<?php

include_once("models/CategoriaDAO.php");
include_once("models/Categoria.php");

class categoriaController
{
    public function index()
    {
        Auth::requireAdmin();
        $categorias = CategoriaDAO::getAll();
        $view = "views/categorias/listado.php";
        include_once 'views/main.php';
    }

    public function create()
    {
        Auth::requireAdmin();
        $view = "views/categorias/create.php";
        include_once 'views/main.php';
    }

    
    public function store()
    {
        Auth::requireAdmin();
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : '';
        $descripcion = isset($_POST['descripcion']) ? trim($_POST['descripcion']) : '';

        if ($nombre === '' || mb_strlen($nombre) > 100) {
            Auth::flash('El nombre de la categoría es obligatorio (máx. 100 caracteres).', 'error');
            header('Location:?controller=categoria&action=create');
            exit;
        }

        try {
            CategoriaDAO::store(new Categoria($nombre, $descripcion));
        } catch (mysqli_sql_exception $e) {
            // nombre UNIQUE
            Auth::flash('Ya existe una categoría con ese nombre.', 'error');
            header('Location:?controller=categoria&action=create');
            exit;
        }

        header('Location:?controller=categoria');
        exit;
    }


    public function destroy()
    {
        Auth::requireAdmin();

        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=categoria');
            exit;
        }

        try {
            CategoriaDAO::destroy((int) $_GET['id']);
        } catch (mysqli_sql_exception $e) {
            // FK de productos
            Auth::flash('No se puede eliminar: la categoría tiene productos.', 'error');
        }
        header('Location:?controller=categoria');
        exit;
    }

    public function show()
    {
        Auth::requireAdmin();

        if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
            header('Location:?controller=categoria');
            exit;
        }

        $categoria = CategoriaDAO::getById((int) $_GET['id']);
        if ($categoria === null) {
            header('Location:?controller=categoria');
            exit;
        }

        $view = "views/categorias/show.php";
        include_once 'views/main.php';
    }
}