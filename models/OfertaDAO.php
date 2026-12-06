<?php
include_once("config/dataBase.php");
include_once("models/Oferta.php");
include_once("models/Producto.php");

class OfertaDAO
{
    private const VIGENTE = "activa = 1 AND fecha_inicio <= NOW() AND (fecha_fin IS NULL OR fecha_fin >= NOW())
        AND (dia_semana IS NULL OR dia_semana = DAYOFWEEK(NOW()))";

    public static function getActivas()
    {
        return self::ofertas("SELECT * FROM ofertas WHERE activa = 1 AND fecha_inicio <= NOW() AND (fecha_fin IS NULL OR fecha_fin >= NOW()) ORDER BY id");
    }

    public static function getVigentes()
    {
        return self::ofertas("SELECT * FROM ofertas WHERE " . self::VIGENTE . " ORDER BY id");
    }

    public static function getVigenteById($id)
    {
        $o = self::ofertas("SELECT * FROM ofertas WHERE id = ? AND " . self::VIGENTE, "i", [(int) $id]);
        return $o[0] ?? null;
    }

    public static function getVigenteByCodigo($codigo)
    {
        $o = self::ofertas(
            "SELECT * FROM ofertas WHERE tipo = 'codigo' AND codigo = ? AND " . self::VIGENTE,
            "s",
            [trim((string) $codigo)]
        );
        return $o[0] ?? null;
    }

    public static function getProductoIds($ofertaId)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("SELECT producto_id FROM oferta_producto WHERE oferta_id = ?");
        $stmt->bind_param("i", $ofertaId);
        $stmt->execute();
        $ids = array_map('intval', array_column($stmt->get_result()->fetch_all(MYSQLI_ASSOC), 'producto_id'));

        $stmt->close();
        $con->close();

        return $ids;
    }

    public static function getProductos($ofertaId)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare(
            "SELECT p.* FROM productos p
             INNER JOIN oferta_producto op ON op.producto_id = p.id
             WHERE op.oferta_id = ? AND p.activo = 1 ORDER BY p.id"
        );
        $stmt->bind_param("i", $ofertaId);
        $stmt->execute();
        $result = $stmt->get_result();

        $productos = [];
        while ($producto = $result->fetch_object("Producto")) {
            $productos[] = $producto;
        }

        $stmt->close();
        $con->close();

        return $productos;
    }

    private static function ofertas($sql, $tipos = '', array $params = [])
    {
        $con = DataBase::connect();
        $stmt = $con->prepare($sql);
        if ($tipos !== '') {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();

        $ofertas = [];
        while ($oferta = $result->fetch_object("Oferta")) {
            $ofertas[] = $oferta;
        }

        $stmt->close();
        $con->close();

        return $ofertas;
    }
}