<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
</head>

<body>
    <?php
        $oportunidades = $_POST['oportunidades'];
        $numeroIntroducido = $_POST['numeroIntroducido'];
        echo "el numero que Ud. introdujo es: ".$numeroIntroducido."<br>";
        $numeroSecreto = $_POST['numeroSecreto'];
        //echo "el numero secreto es: ".$numeroSecreto."<br>";
        if ($numeroIntroducido == $numeroSecreto) {
            echo "Enhorabuena, acertaste el número. Has ganado!!!";
            echo "el numero acertado es: ".$numeroSecreto;
        } else {
        if ($oportunidades == 0) {
            echo "Lo siento, has agotado todas tus oportunidades. Has perdido";
            echo "El número secreto es: ".$numeroSecreto;
        } else {
        if ($numeroIntroducido!=$numeroSecreto) {
            if ($numeroSecreto > $numeroIntroducido)
                echo "El número que estoy pensando es mayor que el número que has introducido.<br>";
            else
                echo "El número que estoy pensando es menor que el número que has introducido.<br>";
        }
    ?>
    Te quedan <?= $oportunidades-- ?> oportunidades para adivinar el número.<br>
    Introduce un número del 0 al 99
    <form action="ej8_adivina.php" method="post">
        <input type="number" name="numeroIntroducido" placeholder="0...99" min="0" max="99">
        <input type="hidden" name="oportunidades" value="<?= $oportunidades ?>">
        <input type="hidden" name="numeroSecreto" value="<?php echo($numeroSecreto); ?>">
        <input type="submit" value="Continuar">
    </form>
    <?php
        }
        }
    ?>
</body>

</html> 