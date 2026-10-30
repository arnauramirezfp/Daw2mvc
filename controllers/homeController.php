<?php

class homeController
{
    public function index()
    {
        $view = "views/home/index.php";
        include_once 'views/main.php';
    }

}