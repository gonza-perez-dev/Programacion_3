<?php
    require_once('apertura.php');
    mysqli_set_charset($conn,"utf8");
?>
<!doctype html>
<html lang="es">
    <head>
    <meta charset="utf-8">
        <title>Listado Cliente - Opciones</title>
    </head>
    <body>
        <h2>Listado Cliente - Opciones</h2>
        <table border="1">
        <thead>
        <tr>
        <th>ID</th>
        <th>NOMBRE</th>
        <th>1ER-APELLIDO</th>
        <th>2DO-APELLIDO</th>
        <th>CIUDAD</th>
        <th>CATEGORÍA</th>
        <th>OPERACIONES</th>
        </tr>
        </thead>
        <tbody>
        <?php
            $query = "SELECT * FROM cliente";
            $result = mysqli_query($conn, $query);
            $num_rows = mysqli_num_rows($result);
            if ($num_rows > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
        ?>
        <tr>
        <th><?php echo $row['id']; ?></th>
        <th><?php echo $row['nombre']; ?></th>
        <th><?php echo $row['apellido1']; ?></th>
        <th><?php echo $row['apellido2']; ?></th>
        <th><?php echo $row['ciudad']; ?></th>
        <th><?php echo $row['categoria']; ?></th>
        <th>
        <a href= "muestreCliente.php?id=<?php echo $row['id']; ?>">muestre</a>
        <a href="editCliente.php?id=<?php echo $row['id']; ?>">actualice</a>
        <a href="deleteCliente.php?id=<?php echo $row['id']; ?> "
        onClick="return confirm('Seguro de esta acción? ID <?php echo $row['id']; ?> será
        eliminado y una vez eliminado no se podrá recuperar...')">elimine</a>
        </th>
        </tr>
        <?php
            }
            }
        ?>
        </tbody>
        </table>
        <a href="buscarCliente.php">Volver</a>
        <?php
            require_once('cierre.php');
        ?>
    </body>
</html>
