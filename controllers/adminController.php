<?php

    include_once("models/ProductoDAO.php");
    include_once("models/CategoriaDAO.php");
class adminController
{
    public function index()
    {
        $view = "views/admin/index.php";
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
    
    public function api(){
        $metodo = $_SERVER["REQUEST_METHOD"];
        if($metodo == "GET"){
            if($_GET['funcion'] == "todos"){
                $productos = ProductoDAO::getAllJson();

            }else if($_GET['funcion'] == "ordenMayorMenor"){
                //Devuelvo todos los productos en orden de mayor a menor
            }
        }else if($metodo == "POST"){

        }
        echo json_encode("hola");
    }
}