<?php
declare(strict_types=1);

$carrito = [
    ["producto" => "Portátil", "precio" => 1200, "cantidad" => 1],
    ["producto" => "Ratón",    "precio" => 25,   "cantidad" => 2],
    ["producto" => "Teclado",  "precio" => 45,   "cantidad" => 1],
];

function calcularTotal(array $carrito): float {
    $total = 0.0;
    foreach ($carrito as $item) {
        $precio = (float)($item["precio"] ?? 0);
        $cantidad = (int)($item["cantidad"] ?? 0);
        $total += $precio * $cantidad;
    }
    return $total;
}

echo "=== Carrito de compras ===\n\n";

$totalSinDescuento = calcularTotal($carrito);

foreach ($carrito as $item) {
    $producto = (string)$item["producto"];
    $precio = (float)$item["precio"];
    $cantidad = (int)$item["cantidad"];
    $subtotal = $precio * $cantidad;

    echo "Producto: {$producto}\n";
    echo "Precio unitario: " . number_format($precio, 2, '.', '') . " €\n";
    echo "Cantidad: {$cantidad}\n";
    echo "Subtotal: " . number_format($subtotal, 2, '.', '') . " €\n";
    echo "--------------------------\n";
}

$porcentaje = 0.0;
if ($totalSinDescuento > 1000) $porcentaje = 0.10;
elseif ($totalSinDescuento > 500) $porcentaje = 0.05;

$descuento = $totalSinDescuento * $porcentaje;
$totalFinal = $totalSinDescuento - $descuento;

echo "\nTotales:\n";
echo "Total sin descuento: " . number_format($totalSinDescuento, 2, '.', '') . " €\n";
echo "Descuento aplicado: " . (($porcentaje * 100) . "%") . " (" . number_format($descuento, 2, '.', '') . " €)\n";
echo "Total final: " . number_format($totalFinal, 2, '.', '') . " €\n";
