<?php

class DataBase
{
    private const DB_HOST = 'localhost';
    private const DB_USER = 'xtqagmwu_root';
    private const DB_PASS = 'Informatica_1';
    private const DB_NAME = 'xtqagmwu_Daw2mvc';

    public static function connect(
        $host = self::DB_HOST,
        $user = self::DB_USER,
        $pass = self::DB_PASS,
        $db = self::DB_NAME,
    ) {
        $con = new mysqli($host, $user, $pass, $db);

        if ($con->connect_error) {
            die("ERROR!!: No te puedes conectar: " . $con->connect_error);
        }

        $con->set_charset("utf8mb4");

        return $con;
    }
}