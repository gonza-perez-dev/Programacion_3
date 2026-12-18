<?php
require_once('apertura.php');
mysqli_set_charset($conn,"utf8");
$id = $_GET['id'];
$msg = "";
$nom = $a1 = $a2 = $ci = $ca = "";
if (isset($_POST['submit'])) {
 if (isset($_POST['nombre'])) {
 $nom = $_POST['nombre'];
 }
 if (isset($_POST['apellido1'])) {
 $a1 = $_POST['apellido1'];
 }
 if (isset($_POST['apellido2'])) {
 $a2 = $_POST['apellido2'];
 }
 if (isset($_POST['ciudad'])) {
 $ci = $_POST['ciudad'];
 }
 if (isset($_POST['categoria'])) {
 $ca = $_POST['categoria'];
 }
 $query = "UPDATE cliente
 SET nombre = '$nom', apellido1 = '$a1', apellido2 = '$a2', ciudad =
'$ci', categoria = '$ca'
 WHERE id= '$id'";
 $result = mysqli_query($conn, $query);
 if ($result) {
 $msg = "Actualización exitosa!";
 } else {
 $msg = "Error occurs while updating the query";
 }
}
?>
<!doctype html>
<html lang="es">
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <title>Editar registro Cliente</title>
</head>
<body>
 <span><?php echo $msg; ?></span>
 <?php
 $query = "SELECT * FROM cliente WHERE id= '$id'";
 $result = mysqli_query($conn, $query);
 while ($row = mysqli_fetch_assoc($result)) {
 ?>
 <h2>Edite registro del cliente:</h2>
<form action="" method="post">
 <label>Nombre</label>
<input type="text" name="nombre" value="<?php echo
$row['nombre']; ?>">
 <label>1er apellido</label>
<input type="text" name="apellido1" value="<?php echo
$row['apellido1']; ?>">
 <label>2do apellido</label>
<input type="text" name="apellido2" value="<?php echo
$row['apellido2']; ?>">
 <p></p>
<label>Ciudad</label>
<input type="text" name="ciudad" value="<?php echo
$row['ciudad']; ?>">
 <label>Categoría</label>
<input type="text" name="categoria" value="<?php echo
$row['categoria']; ?>">
 <button type="submit" name="submit">Guarde cambios</button>
 </form>
 <?php
 }
 ?>
 <a href="index2.php">Volver</a>
</body>
<?php
require_once('cierre.php');
?>
</html>