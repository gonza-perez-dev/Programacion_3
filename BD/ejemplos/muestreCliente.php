<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
</head>
<body>
<?php
include 'apertura.php';
mysqli_set_charset($conn,"utf8");
$id = $_GET["id"];
?>
<table border="1">
<thead>
 <tr>
 <th>ID</th>
 <th>NOMBRE</th>
 <th>1ER-APELLIDO</th>
 <th>2DO-APELLIDO</th>
 <th>CIUDAD</th>
 <th>CATEGORÍA</th>
 </tr>
</thead>
<tbody>
<?php
$sql = "SELECT * FROM cliente WHERE id = '$id'";
$resultado = mysqli_query($conn, $sql);
if (mysqli_num_rows($resultado) > 0) {
 while($row = mysqli_fetch_assoc($resultado)) {
 ?>
 <tr>
 <td><?php echo $row['id']; ?></td>
 <td><?php echo $row['nombre']; ?></td>
 <td><?php echo $row['apellido1']; ?></td>
 <td><?php echo $row['apellido2']; ?></td>
 <td><?php echo $row['ciudad']; ?></td>
 <td><?php echo $row['categoria']; ?></td>
 </tr>
<?php
 }
}
?>
</tbody>
</table>
<?php
include 'cierre.php';
?>
<a href="index2.php">Volver</a>
</body>
</html>