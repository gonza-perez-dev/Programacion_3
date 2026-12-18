<?php
require_once('apertura.php');
$id = $_GET['id'];
$msg = "";
if (isset($id)) {
 $query = "DELETE FROM cliente WHERE id= '$id'";
 $result = mysqli_query($conn, $query);
 if ($result) {
 $msg = 'Actualización de tabla exitosa';
 } else {
 $msg = 'Error ocurrido durante la actualización';
 }
}
?>
<!doctype html>
<html lang="es">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">

</head>
<body>
 <span><?php echo $msg; ?></span>
 <a href="index2.php">Volver</a>
</body>
<?php
require_once('cierre.php');
?>
</html>