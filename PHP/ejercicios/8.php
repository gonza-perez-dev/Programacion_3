<?php
$positivos = 0;
$negativos = 0;
$ceros = 0;
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Guardar los números en un arreglo
    $numeros = $_POST["numeros"];

    foreach ($numeros as $num) {
        if ($num > 0) {
            $positivos++;
        } elseif ($num < 0) {
            $negativos++;
        } else {
            $ceros++;
        }
    }

    $resultado = "Positivos: $positivos <br>" .
                 "Negativos: $negativos <br>" .
                 "Ceros: $ceros";
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Contar números</title>
</head>
<body>
    <h2>Ingrese 10 números</h2>
    <form method="POST">
        <?php for ($i = 0; $i < 10; $i++) { ?>
            <input type="number" name="numeros[]" required><br><br>
        <?php } ?>
        <button type="submit">Calcular</button>
    </form>
    <hr>
    <?php
        echo $resultado;
    ?>
</body>
</html>