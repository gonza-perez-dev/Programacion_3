<?php
    // Valores por defecto
    $accion = $_POST["accion"] ?? "";
    $nombre = $_POST["nombre"] ?? "";
    $precio = $_POST["precio"] ?? 0;
    $stock = $_POST["stock"] ?? 0;
    $cantidad = $_POST["cantidad"] ?? 0;
    $resultado = "";
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $producto = [
        "nombre" => $nombre,
        "precio" => $precio,
        "stock" => $stock
        ];
        switch ($accion) {
            case "alta":
            $producto["stock"] += $cantidad;
            $resultado = "Alta de producto: {$producto["nombre"]}<br>
            Stock actualizado: {$producto["stock"]}";
            break;

            $resultado = "Stock actualizado: {$producto["stock"]}";
            case "venta":
            if ($producto["stock"] < $cantidad) {
            $resultado = "Stock insuficiente";
            break;
            }
            $total = $producto["precio"] * $cantidad;
            if ($cantidad >= 3) {
            $total *= 0.9;
            }
            $producto["stock"] -= $cantidad;
            $resultado = "Venta realizada<br>
            Total: $total<br>
            Stock restante: {$producto["stock"]}";
            break;
            case "eliminar":
            $resultado = "Producto eliminado: {$producto["nombre"]}";
            break;
            case "reporte":
            $resultado = "Producto: {$producto["nombre"]}<br>
            Precio: {$producto["precio"]}<br>
            Stock: {$producto["stock"]}";
            break;
            default:
            $resultado = "Acción no válida";
        }
    }
?>

<!-- FORMULARIO -->

<form method="POST">
    <label>Acción:</label>
    <select name="accion" required>
    <option value="">Seleccionar</option>
    <option value="alta">Alta</option>
    <option value="venta">Venta</option>
    <option value="eliminar">Eliminar</option>
    <option value="reporte">Reporte</option>
    </select><br><br>
    <label>Nombre producto:</label>
    <input type="text" name="nombre" required><br><br>
    <label>Precio:</label>
    <input type="number" name="precio" required><br><br>
    <label>Stock:</label>
    <input type="number" name="stock" required><br><br>
    <label>Cantidad:</label>
    <input type="number" name="cantidad" required><br><br>
    <button type="submit">Procesar</button>
</form>
<hr>
<?php
    echo $resultado;
?>