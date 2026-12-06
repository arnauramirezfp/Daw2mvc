<?php
include_once("models/ProductoDAO.php");
include_once("models/IngredienteDAO.php");

/**
 * Carrito guardado en la sesión.
 *
 * $_SESSION['carrito'] = [
 *   clave => ['producto_id' => 3, 'cantidad' => 2, 'quitar' => [ids], 'anadir' => [ids]],
 * ]
 *
 * La clave identifica producto + personalización: el mismo bocadillo con ingredientes
 * distintos son líneas distintas. En la sesión solo van ids y cantidades; los precios
 * se calculan siempre leyendo la BD, así que nunca se fían del navegador.
 */
class Carrito
{
    public const MAX_CANTIDAD = 20;

    /** Líneas guardadas (descarta formatos antiguos o corruptos). */
    public static function items()
    {
        $items = [];
        foreach (($_SESSION['carrito'] ?? []) as $clave => $l) {
            if (is_array($l) && isset($l['producto_id'], $l['cantidad'])) {
                $items[$clave] = [
                    'producto_id' => (int) $l['producto_id'],
                    'cantidad' => max(1, min(self::MAX_CANTIDAD, (int) $l['cantidad'])),
                    'quitar' => array_map('intval', $l['quitar'] ?? []),
                    'anadir' => array_map('intval', $l['anadir'] ?? []),
                ];
            }
        }
        $_SESSION['carrito'] = $items;
        return $items;
    }

    public static function unidades()
    {
        return array_sum(array_column(self::items(), 'cantidad'));
    }

    public static function clave($productoId, array $quitar, array $anadir)
    {
        sort($quitar);
        sort($anadir);
        return md5((int) $productoId . '|' . implode(',', $quitar) . '|' . implode(',', $anadir));
    }

    /**
     * Convierte lo que envía el formulario en listas de ids válidas.
     * $baseMarcados: ids de ingredientes de serie que siguen marcados (null = sin cambios).
     * Quitar = los de serie que ya no están marcados.
     * Añadir = solo ingredientes activos de la BD que el producto no lleva de serie.
     */
    public static function ingredientesValidos($productoId, $baseMarcados, $extrasMarcados)
    {
        $base = array_map(fn($i) => (int) $i->getId(), IngredienteDAO::getByProducto($productoId));

        $quitar = [];
        if ($baseMarcados !== null) {
            $quitar = array_values(array_diff($base, array_map('intval', (array) $baseMarcados)));
        }

        $disponibles = array_map(fn($i) => (int) $i->getId(), IngredienteDAO::getAllActivos());
        $permitidos = array_diff($disponibles, $base);
        $anadir = array_values(array_intersect(array_map('intval', (array) $extrasMarcados), $permitidos));

        sort($quitar);
        sort($anadir);
        return [$quitar, $anadir];
    }

    public static function add($productoId, $cantidad, array $quitar, array $anadir)
    {
        $items = self::items();
        $clave = self::clave($productoId, $quitar, $anadir);

        if (isset($items[$clave])) {
            $items[$clave]['cantidad'] = min(self::MAX_CANTIDAD, $items[$clave]['cantidad'] + $cantidad);
        } else {
            $items[$clave] = [
                'producto_id' => (int) $productoId,
                'cantidad' => max(1, min(self::MAX_CANTIDAD, (int) $cantidad)),
                'quitar' => $quitar,
                'anadir' => $anadir,
            ];
        }
        $_SESSION['carrito'] = $items;
    }

    public static function actualizarCantidad($clave, $cantidad)
    {
        $items = self::items();
        if (isset($items[$clave])) {
            $items[$clave]['cantidad'] = max(1, min(self::MAX_CANTIDAD, (int) $cantidad));
            $_SESSION['carrito'] = $items;
        }
    }

    public static function eliminar($clave)
    {
        $items = self::items();
        unset($items[$clave]);
        $_SESSION['carrito'] = $items;
    }

    /** Cambia los ingredientes de una línea. Devuelve su nueva clave (o null si no existe). */
    public static function reconfigurar($clave, array $quitar, array $anadir)
    {
        $items = self::items();
        if (!isset($items[$clave])) {
            return null;
        }

        $linea = $items[$clave];
        unset($items[$clave]);
        $_SESSION['carrito'] = $items;

        self::add($linea['producto_id'], $linea['cantidad'], $quitar, $anadir);
        return self::clave($linea['producto_id'], $quitar, $anadir);
    }

    public static function vaciar()
    {
        unset($_SESSION['carrito'], $_SESSION['codigo_promo']);
    }

    public static function getCodigo()
    {
        return $_SESSION['codigo_promo'] ?? null;
    }

    public static function setCodigo($codigo)
    {
        $_SESSION['codigo_promo'] = $codigo;
    }

    public static function quitarCodigo()
    {
        unset($_SESSION['codigo_promo']);
    }

    /**
     * Líneas listas para mostrar o cobrar, con los precios recalculados desde la BD:
     * precio unitario = precio del producto + extra de cada ingrediente añadido.
     */
    public static function lineas()
    {
        $lineas = [];
        $baseCache = [];
        $items = self::items();

        foreach ($items as $clave => $l) {
            $producto = ProductoDAO::getById($l['producto_id']);
            if ($producto === null || !(int) $producto->getActivo()) {
                unset($items[$clave]); // el producto ya no está disponible
                continue;
            }

            $pid = $l['producto_id'];
            $baseCache[$pid] ??= IngredienteDAO::getByProducto($pid);
            $base = $baseCache[$pid];

            $quitados = array_values(array_filter($base, fn($i) => in_array((int) $i->getId(), $l['quitar'], true)));
            $anadidos = IngredienteDAO::getByIds($l['anadir']);

            $extra = array_sum(array_map(fn($i) => (float) $i->getPrecioExtra(), $anadidos));
            $unitario = round((float) $producto->getPrecio() + $extra, 2);

            $lineas[] = [
                'clave' => $clave,
                'producto' => $producto,
                'cantidad' => $l['cantidad'],
                'base' => $base,
                'quitados' => $quitados,
                'anadidos' => $anadidos,
                'extra' => round($extra, 2),
                'precio_unitario' => $unitario,
                'subtotal' => round($unitario * $l['cantidad'], 2),
            ];
        }

        $_SESSION['carrito'] = $items;
        return $lineas;
    }

    public static function subtotal(array $lineas)
    {
        return round(array_sum(array_column($lineas, 'subtotal')), 2);
    }
}