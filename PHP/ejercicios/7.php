<?php
$opcion = "multiplicar"; // sumar, restar, multiplicar, dividir
$num1 = 10;
$num2 = 5;
switch ($opcion) {
 case "sumar":
 $resultado = $num1 + $num2;
 echo "Resultado: $resultado";
 break;
 case "restar":
 $resultado = $num1 - $num2;
 echo "Resultado: $resultado";
 break;
 case "multiplicar":
 $resultado = $num1 * $num2;
 echo "Resultado: $resultado";
 break;
 case "dividir":
 // Validación importante
 if ($num2 == 0) {
 echo "Error: no se puede dividir por cero";
 break;
 }
 $resultado = $num1 / $num2;
 echo "Resultado: $resultado";
 break;
 default:
 echo "Opción no válida";
 break;
}
?>