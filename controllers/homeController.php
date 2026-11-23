<?php

    include_once("models/ProductoDAO.php");
    include_once("models/CategoriaDAO.php");
class homeController
{
    public function index()
    {
        $view = "views/home/index.php";
        include_once 'views/main.php';
    }

    /*public function carta()
    {
        $productos = ProductoDAO::getAll();
        $categorias = CategoriaDAO::getAll();

        $view = "views/home/carta.php";
        include_once 'views/main.php';
    }
        */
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
        $todosProductos = ProductoDAO::getAll();

        $view = "views/home/carta.php";
        include_once 'views/main.php';
    }
    public function api(){
        $metodo = $_SERVER["REQUEST_METHOD"];
        if($metodo == "GET"){
            if($_GET['funcion'] == "todos"){
                $productos = ProductoDAO::getAllJson();

                echo json_encode($productos, JSON_UNESCAPED_UNICODE);
                exit;
            }else if($_GET['funcion'] == "ordenMayorMenor"){
                //Devuelvo todos los productos en orden de mayor a menor
            }
        }else if($metodo == "POST"){

        }
        echo json_encode("hola");
    }
}