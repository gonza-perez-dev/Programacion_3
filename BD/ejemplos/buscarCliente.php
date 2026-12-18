<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Búsqueda Cliente</title>
</head>
<body>
<h2>Búsqueda de Clientes</h2>
<form method="post" action="#">
<p>Buscar en todos los campos de la tabla cliente:</p>
<input type="text" name="buscar" required>
<input type="submit" value="Buscar">
</form>
<?php
if (isset($_POST['buscar'])) {
$buscar = $_POST['buscar'];
include 'apertura.php';
//mysql_set_charset('utf8');
mysqli_set_charset($conn,"utf8");
$sql = "SELECT * FROM cliente
WHERE (nombre LIKE '%$buscar%') OR (apellido1 LIKE '%$buscar%') OR
(apellido2 LIKE '%$buscar%')
OR (ciudad LIKE '%$buscar%') OR (categoria LIKE '%$buscar%')
ORDER BY apellido1";
$resultado = mysqli_query($conn, $sql);
if (mysqli_num_rows($resultado) > 0) {
while($row = mysqli_fetch_assoc($resultado)) {
 echo "<b>id: " . $row["id"].
 "</b> - apellidos: " . $row["apellido1"]. " " . $row["apellido2"].
 " - nombre: " . $row["nombre"].
 " - ciudad: ". $row["ciudad"].
 " - categoría: ". $row["categoria"].
 "<br>";
 }
} else {
 echo "Su búsqueda recoge 0 resultados";
}
}
require_once('cierre.php');
?>
</table>
</body>
</html>
