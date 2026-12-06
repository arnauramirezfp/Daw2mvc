<?php
include_once("config/dataBase.php");
include_once("models/Pedido.php");

class PedidoDAO
{
    /**
     * Crea el pedido, sus líneas (pedido_detalle) y los ingredientes personalizados
     * (pedido_detalle_ingrediente) en una transacción: o se guarda todo o nada.
     *
     * $lineas: resultado de Carrito::lineas() (producto, cantidad, base, quitados, anadidos, precio_unitario).
     * El detalle guarda COPIA del nombre y del precio: el histórico no cambia aunque el
     * producto se edite o se borre.
     * Devuelve el id del pedido.
     */
    public static function crear($usuarioId, array $lineas, $subtotal, $descuento, $total, $metodoPago, $estadoPago, $estado = 'confirmado')
    {
        $con = DataBase::connect();
        $con->begin_transaction();

        try {
            $stmt = $con->prepare("INSERT INTO pedidos (usuario_id, estado, subtotal, descuento, total, metodo_pago, estado_pago) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("isdddss", $usuarioId, $estado, $subtotal, $descuento, $total, $metodoPago, $estadoPago);
            $stmt->execute();
            $pedidoId = $con->insert_id;
            $stmt->close();

            $stmtDetalle = $con->prepare("INSERT INTO pedido_detalle (pedido_id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            $stmtIng = $con->prepare("INSERT INTO pedido_detalle_ingrediente (pedido_detalle_id, ingrediente_id, nombre_ingrediente, precio_extra, accion) VALUES (?, ?, ?, ?, ?)");

            foreach ($lineas as $l) {
                $productoId = (int) $l['producto']->getId();
                $nombre = $l['producto']->getNombre();
                $unitario = $l['precio_unitario'];
                $cantidad = $l['cantidad'];
                $subtotalLinea = $l['subtotal'];

                $stmtDetalle->bind_param("iisdid", $pedidoId, $productoId, $nombre, $unitario, $cantidad, $subtotalLinea);
                $stmtDetalle->execute();
                $detalleId = $con->insert_id;

                $idsQuitados = array_map(fn($i) => (int) $i->getId(), $l['quitados']);

                // Ingredientes de serie: incluidos o quitados
                foreach ($l['base'] as $ing) {
                    $ingId = (int) $ing->getId();
                    $ingNombre = $ing->getNombre();
                    $extra = 0.00;
                    $accion = in_array($ingId, $idsQuitados, true) ? 'quitado' : 'incluido';
                    $stmtIng->bind_param("iisds", $detalleId, $ingId, $ingNombre, $extra, $accion);
                    $stmtIng->execute();
                }

                // Ingredientes añadidos, con su precio extra
                foreach ($l['anadidos'] as $ing) {
                    $ingId = (int) $ing->getId();
                    $ingNombre = $ing->getNombre();
                    $extra = (float) $ing->getPrecioExtra();
                    $accion = 'añadido';
                    $stmtIng->bind_param("iisds", $detalleId, $ingId, $ingNombre, $extra, $accion);
                    $stmtIng->execute();
                }
            }

            $stmtDetalle->close();
            $stmtIng->close();
            $con->commit();
        } catch (Throwable $e) {
            $con->rollback();
            $con->close();
            throw $e;
        }

        $con->close();
        return $pedidoId;
    }

    public static function getByUsuario($usuarioId)
    {
        return self::pedidos("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC", "i", [(int) $usuarioId]);
    }

    public static function getUltimoByUsuario($usuarioId)
    {
        return self::pedidos("SELECT * FROM pedidos WHERE usuario_id = ? ORDER BY fecha_pedido DESC, id DESC LIMIT 1", "i", [(int) $usuarioId])[0] ?? null;
    }

    /** Un pedido SOLO si pertenece a ese usuario (así nadie ve pedidos ajenos). */
    public static function getByIdDeUsuario($id, $usuarioId)
    {
        return self::pedidos("SELECT * FROM pedidos WHERE id = ? AND usuario_id = ?", "ii", [(int) $id, (int) $usuarioId])[0] ?? null;
    }

    /** Líneas del pedido; cada una con su lista 'ingredientes' (nombre_ingrediente, precio_extra, accion). */
    public static function getDetalle($pedidoId)
    {
        $con = DataBase::connect();

        $stmt = $con->prepare("SELECT id, producto_id, nombre_producto, precio_unitario, cantidad, subtotal FROM pedido_detalle WHERE pedido_id = ? ORDER BY id");
        $stmt->bind_param("i", $pedidoId);
        $stmt->execute();
        $lineas = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        $stmt->close();

        $stmt = $con->prepare("SELECT nombre_ingrediente, precio_extra, accion FROM pedido_detalle_ingrediente WHERE pedido_detalle_id = ? ORDER BY id");
        foreach ($lineas as &$linea) {
            $stmt->bind_param("i", $linea['id']);
            $stmt->execute();
            $linea['ingredientes'] = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
        }
        unset($linea);

        $stmt->close();
        $con->close();

        return $lineas;
    }

    /** Cambia el estado de un pedido. Devuelve true si se modificó alguna fila. */
    public static function actualizarEstado($id, $estado)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare("UPDATE pedidos SET estado = ? WHERE id = ?");
        $stmt->bind_param("si", $estado, $id);
        $stmt->execute();
        $cambiado = $stmt->affected_rows > 0;

        $stmt->close();
        $con->close();

        return $cambiado;
    }

    private static function pedidos($sql, $tipos, array $params)
    {
        $con = DataBase::connect();
        $stmt = $con->prepare($sql);
        $stmt->bind_param($tipos, ...$params);
        $stmt->execute();
        $result = $stmt->get_result();

        $pedidos = [];
        while ($pedido = $result->fetch_object("Pedido")) {
            $pedidos[] = $pedido;
        }

        $stmt->close();
        $con->close();

        return $pedidos;
    }
}