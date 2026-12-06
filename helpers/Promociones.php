<?php
include_once("models/OfertaDAO.php");

/**
 * Calcula los descuentos de un carrito. No guarda nada: se recalcula en cada petición,
 * así el total siempre refleja las ofertas vigentes en ese momento.
 *
 *  descuento  → valor % sobre las líneas de los productos de la oferta (o todo el carrito si no tiene)
 *  2x1        → de cada pareja de unidades de esos productos, la más barata es gratis
 *  combo      → si el carrito lleva todos los productos del combo, se cobran por 'valor' en vez de su precio
 *  codigo     → valor % con un código escrito por el cliente (sobre sus productos o sobre todo el carrito)
 */
class Promociones
{
    /**
     * @param array       $lineas Resultado de Carrito::lineas()
     * @param string|null $codigo Código promocional escrito por el cliente
     * @return array ['descuento' => float, 'detalle' => [[nombre, importe]], 'codigo' => null|'ok'|'invalido']
     */
    public static function calcular(array $lineas, $codigo = null)
    {
        $subtotal = Carrito::subtotal($lineas);
        $detalle = [];

        foreach (OfertaDAO::getVigentes() as $oferta) {
            $ids = OfertaDAO::getProductoIds($oferta->getId());
            $importe = 0.0;

            switch ($oferta->getTipo()) {
                case 'descuento':
                    $importe = self::porcentaje($lineas, $ids, (float) $oferta->getValor(), $subtotal);
                    break;
                case '2x1':
                    $importe = self::dosPorUno($lineas, $ids);
                    break;
                case 'combo':
                    $importe = self::combo($lineas, $ids, (float) $oferta->getValor());
                    break;
            }

            if ($importe > 0) {
                $detalle[] = [$oferta->getNombre(), round($importe, 2)];
            }
        }

        $estadoCodigo = null;
        if ($codigo !== null && $codigo !== '') {
            $oferta = OfertaDAO::getVigenteByCodigo($codigo);
            if ($oferta === null) {
                $estadoCodigo = 'invalido';
            } else {
                $estadoCodigo = 'ok';
                $yaDescontado = array_sum(array_column($detalle, 1));
                $base = max(0, $subtotal - $yaDescontado);
                $importe = self::porcentaje($lineas, OfertaDAO::getProductoIds($oferta->getId()), (float) $oferta->getValor(), $base);
                if ($importe > 0) {
                    $detalle[] = ['Código ' . $oferta->getCodigo(), round(min($importe, $base), 2)];
                }
            }
        }

        // Nunca se descuenta más que el subtotal
        $descuento = min($subtotal, round(array_sum(array_column($detalle, 1)), 2));

        return ['descuento' => $descuento, 'detalle' => $detalle, 'codigo' => $estadoCodigo];
    }

    private static function porcentaje(array $lineas, array $ids, $porcentaje, $baseTodoElCarrito)
    {
        $base = empty($ids)
            ? $baseTodoElCarrito
            : array_sum(array_map(
                fn($l) => in_array((int) $l['producto']->getId(), $ids, true) ? $l['subtotal'] : 0,
                $lineas
            ));

        return $base * $porcentaje / 100;
    }

    private static function dosPorUno(array $lineas, array $ids)
    {
        $unidades = [];
        foreach ($lineas as $l) {
            if (in_array((int) $l['producto']->getId(), $ids, true)) {
                for ($i = 0; $i < $l['cantidad']; $i++) {
                    $unidades[] = $l['precio_unitario'];
                }
            }
        }

        rsort($unidades); // de mayor a menor: en cada pareja se regala la más barata
        $gratis = 0.0;
        for ($i = 1; $i < count($unidades); $i += 2) {
            $gratis += $unidades[$i];
        }
        return $gratis;
    }

    private static function combo(array $lineas, array $ids, $precioCombo)
    {
        if (empty($ids)) {
            return 0.0;
        }

        // Unidades de cada producto del combo que hay en el carrito
        $cantidades = array_fill_keys($ids, 0);
        $precioLista = array_fill_keys($ids, 0.0);
        foreach ($lineas as $l) {
            $pid = (int) $l['producto']->getId();
            if (isset($cantidades[$pid])) {
                $cantidades[$pid] += $l['cantidad'];
                $precioLista[$pid] = (float) $l['producto']->getPrecio();
            }
        }

        $veces = min($cantidades); // combos completos que se pueden formar
        if ($veces < 1) {
            return 0.0;
        }

        // Cada combo ahorra: suma de precios de lista - precio del combo
        return $veces * max(0, array_sum($precioLista) - $precioCombo);
    }
}