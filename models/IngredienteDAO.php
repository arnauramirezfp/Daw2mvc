<?php
include_once("config/dataBase.php");
include_once("models/Ingrediente.php");

class IngredienteDAO
{
    /** Todos los ingredientes disponibles (los que se pueden añadir). */
    public static function getAllActivos()
    {
        return self::consultar("SELECT * FROM ingredientes WHERE activo = 1 ORDER BY nombre");
    }

    /** Ingredientes que lleva de serie un producto (tabla producto_ingrediente). */
    public static function getByProducto($productoId)
    {
        return self::consultar(
            "SELECT i.* FROM ingredientes i
             INNER JOIN producto_ingrediente pi ON pi.ingrediente_id = i.id
             WHERE pi.producto_id = ? AND i.activo = 1
             ORDER BY i.nombre",
            "i",
            [(int) $productoId]
        );
    }

    /** Ingredientes activos a partir de una lista de ids. */
    public static function getByIds(array $ids)
    {
        $ids = array_values(array_unique(array_map('intval', $ids)));
        if (empty($ids)) {
            return [];
        }

        $marcadores = implode(',', array_fill(0, count($ids), '?'));
        return self::consultar(
            "SELECT * FROM ingredientes WHERE activo = 1 AND id IN ($marcadores) ORDER BY nombre",
            str_repeat('i', count($ids)),
            $ids
        );
    }

    private static function consultar($sql, $tipos = '', array $params = [])
    {
        $con = DataBase::connect();
        $stmt = $con->prepare($sql);
        if ($tipos !== '') {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $ingredientes = [];
        while ($ingrediente = $result->fetch_object("Ingrediente")) {
            $ingredientes[] = $ingrediente;
        }

        $stmt->close();
        $con->close();

        return $ingredientes;
    }
}