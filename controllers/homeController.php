<?php

    include_once("models/ProductoDAO.php");
    include_once("models/CategoriaDAO.php");
    include_once("models/OfertaDAO.php");
class homeController
{
    public function index()
    {
        $fullWidth = true;
        $destacados = array_slice(ProductoDAO::getAllActivos(), 0, 3);
        $ofertas = array_slice(OfertaDAO::getActivas(), 0, 3);
        $view = "views/home/index.php";
        include_once 'views/main.php';
    }

    public function carta()
    {
        $categorias = [
            'clasicos' => ['id' => 4, 'limite' => 6],
            'temporada' => ['id' => 7, 'limite' => 4],
            'vegetarianos' => ['id' => 6, 'limite' => 3],
            'combos' => ['id' => 8, 'limite' => 4],
            'grupos' => ['id' => 9, 'limite' => 2]
        ];

        $categoriaSeleccionada = $_GET['categoria'] ?? 'clasicos';

        if (!isset($categorias[$categoriaSeleccionada])) {
            $categoriaSeleccionada = 'clasicos';
        }

        $idCategoria = $categorias[$categoriaSeleccionada]['id'];
        $limite = $categorias[$categoriaSeleccionada]['limite'];

        $productos = ProductoDAO::getAllByCategory($idCategoria, $limite);
        $todosProductos = ProductoDAO::getAllActivos();

        $view = "views/home/carta.php";
        include_once 'views/main.php';
    }
    public function api()
    {
        $metodo = $_SERVER["REQUEST_METHOD"];
        $funcion = $_GET['funcion'] ?? '';

        if ($metodo == "GET" && $funcion == "todos") {
            echo json_encode(ProductoDAO::getAllJson(), JSON_UNESCAPED_UNICODE);
            exit;
        }

        http_response_code(400);
        echo json_encode(["error" => "Petición no soportada"]);
        exit;
    }
}