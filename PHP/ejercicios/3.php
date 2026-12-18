<?php
    $carrito = [
    ["producto" => "Teclado", "precio" => 15000, "cantidad" => 2],
    ["producto" => "Mouse", "precio" => 8000, "cantidad" => 0],
    ["producto" => "Monitor", "precio" => 120000, "cantidad" => 1],
    ["producto" => "Notebook", "precio" => 450000, "cantidad" => 3]
    ];
    $i = 0;
    $total = 0;
    $totalProductos = count($carrito);
    while ($i < $totalProductos) {
        $item = $carrito[$i];
        // Validación: si cantidad es 0, lo salta
        if ($item["cantidad"] == 0) {
            $i++;
            continue;
        }
        $precio = $item["precio"];
        $cantidad = $item["cantidad"];
        // Descuento por compra grande
        if ($cantidad >= 3) {
            $precio *= 0.8; // 20% descuento
        }
        $subtotal = $precio * $cantidad;
        $total += $subtotal;
        echo "Producto: {$item["producto"]} <br>";
        echo "Cantidad: $cantidad <br>";
        echo "Precio final: $precio <br>";
        echo "Subtotal: $subtotal <br><hr>";
        // Corte anticipado si el total supera cierto monto
        if ($total > 500000) {
            echo "<strong>Se alcanzó el límite de compra</strong><br>";
            break;
        }
        $i++;
    }
    echo "<strong>Total a pagar: $total</strong>";
?>