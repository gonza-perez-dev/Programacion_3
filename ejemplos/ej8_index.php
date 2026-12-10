<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Adivina el número</title>
</head>

<body>
    <?php $num=rand(0, 99); ?>

    Adivina el número que estoy pensando.
    Tienes 10 oportunidades!
    <form action="ej8_adivina.php" method="post">
        <input type="hidden" name="numeroSecreto" value="<?php echo($num); ?>">
        <input type="number" name="numeroIntroducido" placeholder="0...99" min="0" max="99">
        <input type="hidden" name="oportunidades" value="9">
        <input type="submit" value="Continuar">
    </form>
</body>

</html> 