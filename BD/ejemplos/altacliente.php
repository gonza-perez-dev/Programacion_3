<!DOCTYPE html>
<html>
    <head>
        <meta charset="UTF-8">
        <title>Alta Cliente</title>
    </head>
    <body>
        <h1>Base de datos -> tabla: <u>Cliente</u></h1>
        <h2>Alta de cliente</h2>
        <form action="altaClienteAccion.php" method="post">
            NOMBRE <input type="text" name="nombre" required><br>
            APELLIDO(1) <input type="text" name="apellido1" required><br>
            APELLIDO(2) <input type="text" name="apellido2"><br>
            CIUDAD<input type="text" name="ciudad"><br>
            CATEGORÍA<input type="number" name="categoria" required><br>
            <input type="submit" value="Enviar">
        </form>
    </body>
</html>
