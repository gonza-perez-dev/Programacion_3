<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Registro Cliente</title>
    </head>
    <body>
        <?php
            $nom=$_POST['nombre'];
            $a1=$_POST['apellido1'];
            $a2=$_POST['apellido2'];
            $ciudad=$_POST['ciudad'];
            $cat=$_POST['categoria'];
            include 'apertura.php';
            mysqli_set_charset($conn,"utf8");
            $insercion =
            "INSERT INTO cliente (nombre, apellido1, apellido2, ciudad, categoria)
            VALUES ('$nom','$a1','$a2','$ciudad','$cat')";
            if (($result = mysqli_query($conn, $insercion)) === false) {
                die(mysqli_error($conn));
            }
            else{
                echo "Nuevo registro creado";
                include 'cierre.php';
                echo "Vuelva a la <a href='alta.php'>página de alta de cliente</a>";
            }
        ?>
    </body>
</html>
