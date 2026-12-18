<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Pedidos</title>
</head>
<body>
<?php
include 'apertura.php';
mysqli_set_charset($conn,"utf8");
//SE UTILIZA LA PALABRA AS EN LA CONSULTA SQL PARA REDEFINIR EL ATRIBUTO Y ASI USARLO
//LUEGO EN LA CREACION DE LA TABLA
$sql = "
SELECT pedido.id AS idp, total, fecha, cliente.apellido1 AS cliape,
       vendedor.apellido1 AS comape
FROM pedido, cliente, vendedor
WHERE pedido.id_cliente = cliente.id
  AND pedido.id_vendedor = vendedor.id
ORDER BY pedido.id";
$result = mysqli_query($conn, $sql);
if (mysqli_num_rows($result) > 0) {
echo "
<p>Listado de Pedidos</p>
<table border='1'>
<tr>
<td><b>Identificador</b></td>
<td><b>Total</b></td>
<td><b>Fecha</b></td>
<td><b>Cliente</b></td>
<td><b>Vendedor</b></td>
</tr>
";
while($row = mysqli_fetch_assoc($result)) {
?>
<tr>
<td><?php echo $row['idp'];?></td>
<td><?php echo $row['total'];?></td>
<td><?php echo $row['fecha'];?></td>
<td><?php echo $row['cliape'];?></td>
<td><?php echo $row['comape'];?></td>
</tr>
<?php
 }
} else {
 echo "0 results";
}
include 'cierre.php';
?>
</body>
</html>
