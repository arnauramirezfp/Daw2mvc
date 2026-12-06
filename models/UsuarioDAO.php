<?php
include_once("config/dataBase.php");
include_once("models/Usuario.php");

class UsuarioDAO
{
    public static function getAll()
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM usuarios");
        $stmt->execute();
        $result = $stmt->get_result();

        $usuarios = [];
        while ($usuario = $result->fetch_object("Usuario")) {
            $usuarios[] = $usuario;
        }

        $stmt->close();
        $con->close();

        return $usuarios;
    }

    public static function login($email, $password)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        if ($usuario === null || $usuario === false) {
            password_verify($password, '$2y$10$FnJfoZXmtLxkgh3pK8hWKuxizRH1zEzPgESJfSauVsMMosZ6YR1NG');
            return null;
        }

        if (password_verify($password, $usuario->getPassword())) {
            return $usuario;
        }

        return null;
    }

    public static function update($usuario)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("UPDATE usuarios SET nombre = ?, email = ?, telefono = ?, direccion = ?, fecha_nacimiento = ? WHERE id = ?");

        $nombre = $usuario->getNombre();
        $email = $usuario->getEmail();
        $telefono = $usuario->getTelefono();
        $direccion = $usuario->getDireccion();
        $fecha_nacimiento = $usuario->getFechaNacimiento();
        $id = $usuario->getId();

        $stmt->bind_param("sssssi", $nombre, $email, $telefono, $direccion, $fecha_nacimiento, $id);

        $stmt->execute();

        $stmt->close();
        $con->close();
    }


    public static function getById($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $result = $stmt->get_result();

        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        return $usuario ?: null;
    }

    public static function getByEmail($email)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT * FROM usuarios WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        $usuario = $result->fetch_object("Usuario");

        $stmt->close();
        $con->close();

        return $usuario ?: null;
    }

    public static function store($usuario)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("INSERT INTO usuarios (nombre, email, `password`, telefono, direccion, fecha_nacimiento, rol) VALUES (?, ?, ?, ?, ?, ?, ?)");

        $nombre = $usuario->getNombre();
        $email = $usuario->getEmail();
        $password = $usuario->getPassword();
        $telefono = $usuario->getTelefono();
        $direccion = $usuario->getDireccion();
        $fecha_nacimiento = $usuario->getFechaNacimiento();
        $rol = $usuario->getRol();

        $stmt->bind_param("sssssss", $nombre, $email, $password, $telefono, $direccion, $fecha_nacimiento, $rol);

        try {
            $stmt->execute();
            $id = $con->insert_id;
        } finally {
            $stmt->close();
            $con->close();
        }

        return $id;
    }

    public static function emailExiste($email)
    {
        return self::getByEmail($email) !== null;
    }

    public static function destroy($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM usuarios WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();

        $stmt->close();
        $con->close();
    }
}