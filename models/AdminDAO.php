<?php
include_once("config/dataBase.php");

/**
 * Consultas del panel de administración. Devuelven arrays asociativos listos para json_encode.
 * Todas las sentencias usan prepared statements.
 */
class AdminDAO
{
    const ESTADOS = ['pendiente', 'confirmado', 'preparando', 'enviado', 'entregado', 'cancelado'];
    const ESTADOS_PAGO = ['pendiente', 'pagado', 'fallido'];

    private static function filas($con, $sql, $tipos = '', array $params = [])
    {
        $stmt = $con->prepare($sql);
        if ($tipos !== '') {
            $stmt->bind_param($tipos, ...$params);
        }
        $stmt->execute();
        $filas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();
        return $filas;
    }

    // ---------- Productos ----------

    public static function productos()
    {
        $con = DataBase::connect();
        $f = self::filas($con, "SELECT p.id, p.categoria_id, c.nombre AS categoria, p.nombre, p.descripcion, p.precio, p.imagen, p.activo
                                FROM productos p JOIN categorias c ON c.id = p.categoria_id ORDER BY p.id");
        $con->close();
        return $f;
    }

    public static function categorias()
    {
        $con = DataBase::connect();
        $f = self::filas($con, "SELECT id, nombre FROM categorias ORDER BY nombre");
        $con->close();
        return $f;
    }

    public static function productoGuardar($id, $nombre, $categoriaId, $descripcion, $precio, $activo)
    {
        $con = DataBase::connect();
        if ($id === null) {
            $stmt = $con->prepare("INSERT INTO productos (nombre, categoria_id, descripcion, precio, activo) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sisdi", $nombre, $categoriaId, $descripcion, $precio, $activo);
            $stmt->execute();
            $id = $con->insert_id;
        } else {
            $stmt = $con->prepare("UPDATE productos SET nombre = ?, categoria_id = ?, descripcion = ?, precio = ?, activo = ? WHERE id = ?");
            $stmt->bind_param("sisdii", $nombre, $categoriaId, $descripcion, $precio, $activo, $id);
            $stmt->execute();
        }
        $stmt->close();
        $con->close();
        return (int) $id;
    }

    public static function productoEliminar($id)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("DELETE FROM productos WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $n = $stmt->affected_rows;
        $stmt->close();
        $con->close();
        return $n;
    }

    // ---------- Usuarios ----------

    public static function usuarios()
    {
        $con = DataBase::connect();
        $f = self::filas($con, "SELECT u.id, u.nombre, u.email, u.telefono, u.rol, u.fecha_registro,
                                COUNT(p.id) AS num_pedidos, COALESCE(SUM(CASE WHEN p.estado <> 'cancelado' THEN p.total END), 0) AS gastado
                                FROM usuarios u LEFT JOIN pedidos p ON p.usuario_id = u.id
                                GROUP BY u.id ORDER BY u.id");
        $con->close();
        return $f;
    }

    public static function usuarioExiste($id)
    {
        $con = DataBase::connect();
        $f = self::filas($con, "SELECT id, nombre, email FROM usuarios WHERE id = ?", "i", [$id]);
        $con->close();
        return $f[0] ?? null;
    }

    // ---------- Pedidos ----------

    private static function sqlPedidos()
    {
        return "SELECT p.id, p.usuario_id, u.nombre AS usuario, u.email, p.estado, p.fecha_pedido, p.subtotal, p.descuento, p.total,
                       p.metodo_pago, p.estado_pago
                FROM pedidos p JOIN usuarios u ON u.id = p.usuario_id";
    }

    public static function pedidos()
    {
        $con = DataBase::connect();
        $f = self::filas($con, self::sqlPedidos() . " ORDER BY p.id DESC");
        $con->close();
        return $f;
    }

    public static function pedidosDeUsuario($usuarioId)
    {
        $con = DataBase::connect();
        $f = self::filas($con, self::sqlPedidos() . " WHERE p.usuario_id = ? ORDER BY p.id DESC", "i", [$usuarioId]);
        $con->close();
        return $f;
    }

    /** Pedido con sus líneas y, en cada línea, los ingredientes personalizados. */
    public static function pedido($id)
    {
        $con = DataBase::connect();
        $p = self::filas($con, self::sqlPedidos() . " WHERE p.id = ?", "i", [$id])[0] ?? null;
        if ($p === null) {
            $con->close();
            return null;
        }

        $lineas = self::filas($con, "SELECT id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal
                                     FROM pedido_detalle WHERE pedido_id = ? ORDER BY id", "i", [$id]);
        foreach ($lineas as &$l) {
            $l['ingredientes'] = self::filas($con, "SELECT nombre_ingrediente, precio_extra, accion
                                                   FROM pedido_detalle_ingrediente WHERE pedido_detalle_id = ? ORDER BY id", "i", [$l['id']]);
        }
        unset($l);

        $p['lineas'] = $lineas;
        $con->close();
        return $p;
    }

    /** Cambia estado, estado de pago y/o precio final (total). Los campos null no se tocan. */
    public static function pedidoActualizar($id, $estado, $estadoPago, $total)
    {
        $con = DataBase::connect();
        if ($estado !== null) {
            $stmt = $con->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
            $stmt->bind_param("si", $estado, $id);
            $stmt->execute();
            $stmt->close();
        }
        if ($estadoPago !== null) {
            $stmt = $con->prepare("UPDATE pedidos SET estado_pago = ? WHERE id = ?");
            $stmt->bind_param("si", $estadoPago, $id);
            $stmt->execute();
            $stmt->close();
        }
        if ($total !== null) {
            $stmt = $con->prepare("UPDATE pedidos SET total = ? WHERE id = ?");
            $stmt->bind_param("di", $total, $id);
            $stmt->execute();
            $stmt->close();
        }
        $con->close();
    }

    /** Añade un producto al pedido al precio ACTUAL del catálogo y recalcula los totales. */
    public static function lineaAnadir($pedidoId, $productoId, $cantidad)
    {
        $con = DataBase::connect();
        $con->begin_transaction();
        try {
            $prod = self::filas($con, "SELECT id, nombre, precio FROM productos WHERE id = ?", "i", [$productoId])[0] ?? null;
            if ($prod === null) {
                $con->rollback();
                $con->close();
                return false;
            }
            $precio = (float) $prod['precio'];
            $sub = round($precio * $cantidad, 2);
            $stmt = $con->prepare("INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("iisdid", $pedidoId, $prod['id'], $prod['nombre'], $precio, $cantidad, $sub);
            $stmt->execute();
            $stmt->close();
            self::recalcular($con, $pedidoId);
            $con->commit();
        } catch (Throwable $e) {
            $con->rollback();
            $con->close();
            throw $e;
        }
        $con->close();
        return true;
    }

    /** Quita una línea (solo si pertenece al pedido indicado) y recalcula los totales. */
    public static function lineaQuitar($pedidoId, $lineaId)
    {
        $con = DataBase::connect();
        $con->begin_transaction();
        try {
            $stmt = $con->prepare("DELETE FROM pedido_detalle WHERE id = ? AND pedido_id = ?");
            $stmt->bind_param("ii", $lineaId, $pedidoId);
            $stmt->execute();
            $n = $stmt->affected_rows;
            $stmt->close();
            if ($n > 0) {
                self::recalcular($con, $pedidoId);
            }
            $con->commit();
        } catch (Throwable $e) {
            $con->rollback();
            $con->close();
            throw $e;
        }
        $con->close();
        return $n > 0;
    }

    /** subtotal = suma de líneas; total = subtotal - descuento (mínimo 0). */
    private static function recalcular($con, $pedidoId)
    {
        $stmt = $con->prepare("UPDATE pedidos p
                               SET p.subtotal = (SELECT COALESCE(SUM(d.subtotal), 0) FROM pedido_detalle d WHERE d.pedido_id = p.id)
                               WHERE p.id = ?");
        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $stmt->close();

        $stmt = $con->prepare("UPDATE pedidos SET descuento = LEAST(descuento, subtotal), total = subtotal - descuento WHERE id = ?");
        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $stmt->close();
    }
}