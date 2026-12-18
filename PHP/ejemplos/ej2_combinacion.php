<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>
    <?php
        if (isset($_GET['submit'])){
            $name = $_GET['nombre'];
            echo "Ud. ha ingresado el nombre: <b> $name </b>";
            if ($name == null){
                echo "<b> vacio </b>";
            }
        }
        else{
            echo "Ingrese su nombre: <b> Invitado </b>";
        }
    ?>
    <form method = "get" action = "<?php echo $_SERVER['PHP_SELF']; ?>">
    <input type="text" name="nombre"><br>
    <input type="submit" name="submit" value="Enviar"><br>
    </form>
</body>
</html> 