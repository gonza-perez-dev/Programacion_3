<!DOCTYPE html>
<html lang="es">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>Clientes</title>
</head>

<body>
    <?php
        // agregar la conexión
        include 'apertura.php';
        // mysqli_set_charset es para que en la pantalla se vean
        // los caracteres especiales como: acentos, ñ, etc
        mysqli_set_charset($conn,"utf8");
        // consulta en SQL para la base de datos
        $sql = "SELECT * FROM cliente";
        // la siguiente función realiza la consulta sobre la base de datos
        $result = mysqli_query($conn, $sql);
        // con la siguiente function se obtiene el número de filas
        //es decir cantidad de registros
        if (mysqli_num_rows($result) > 0) {
        // salida de datos se ubica en cada fila de una tabla
        echo "<p>Listado de Clientes</p>
        <table border='1'>
        <tr>
        <td><b>Identificador</b></td>
        <td><b>Nombre</b></td>
        <td><b>Primer Apellido</b></td>
        <td><b>Segundo Apellido</b></td>
        <td><b>Ciudad</b></td>
        <td><b>Categoría</b></td>
        </tr>
        ";
        // la siguiente función obtiene una fila en un arreglo
        while($row = mysqli_fetch_assoc($result)) {
            echo "<td>".$row["id"]."</td>";
            echo "<td>".$row["nombre"]."</td>";
            echo "<td>".$row["apellido1"]."</td>";
            echo "<td>".$row["apellido2"]."</td>";
            echo "<td>".$row["ciudad"]."</td>";
            echo "<td>".$row["categoria"]."</td>";
            echo "</tr>";
        }
        } else {
            echo "sin resultados para mostrar";
        }
        // cerrar conexión con la BD
        include 'cierre.php';
    ?>
</body>
</html>