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

    public function carta()
    {
        $productos = ProductoDAO::getAll();
        $categorias = CategoriaDAO::getAll();

        $view = "views/home/carta.php";
        include_once 'views/main.php';
    }
}