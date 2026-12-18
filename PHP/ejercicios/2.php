<?php

    $productos = [
        ["nombre" => "Teclado", "precio" => 15000, "stock" => 5],
        ["nombre" => "Mouse", "precio" => 8000, "stock" => 0],
        ["nombre" => "Monitor", "precio" => 120000, "stock" => 3],
        ["nombre" => "Notebook", "precio" => 450000, "stock" => 2]
    ];
    $totalInventario = 0;
    // FOR avanzado: múltiples variables y condiciones
    for ($i = 0, $cantidad = count($productos); $i < $cantidad; $i++) {

        $producto = $productos[$i];
        // Saltar productos sin stock
        if ($producto["stock"] == 0) {
            continue;
        }
        // Aplicar descuento si el precio es mayor a 100000
        $precioFinal = $producto["precio"];
        if ($precioFinal > 100000) {
            $precioFinal *= 0.9; // 10% descuento
        }
        $subtotal = $precioFinal * $producto["stock"];
        $totalInventario += $subtotal;
        echo "Producto: {$producto["nombre"]} <br>";
        echo "Precio final: $precioFinal <br>";
        echo "Stock: {$producto["stock"]} <br>";
        echo "Subtotal: $subtotal <br><br>";
    }
    echo "<strong>Total del inventario: $totalInventario</strong>";

?>
