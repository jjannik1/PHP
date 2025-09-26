<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>

<form action="./AF1_1.php" method="post">
    <label for="num1">Introduce numero 1: </label>
    <input type="number" id="num1" name="num1">
    <label for="num2">Introduce numero 2: </label>
    <input type="number" id="num2" name="num2">
    <button type="submit">Generar Sucesión</button>
</form>

<?php

if (isset($_POST['num1']) && isset($_POST['num2'])){

    $num1 = (int)$_POST['num1'];
    $num2 = (int)$_POST['num2'];

    $sum = $num1 + $num2;

    print "SUMA = $num1 + $num2 = $sum";

    if ($num1 > $num2){
        $rest = $num1 - $num2;

    }
    else {
        $rest = $num2 - $num1;
    }

    print "RESTA = $num1 - $num2 = $rest";

    $mult = $num1 * $num2;

    print "MULTIPLICACION = $num1 * $num2 = $mult";

    if ($num1 == 0 || $num2 == 0){
        print "No se puede dividir entre 0";
    }
    elseif ($num1 > $num2){
        $div = $num1 / $num2;
        print "DIVISION = $num1 / $num2 = $div";
    }
    else{
        $div = $num2 / $num1;
        print "DIVISION = $num1 / $num2 = $div";
    }

    $coso = pow($sum,4);
    $exce = ceil($coso);
    print "REDONDEO POR EXCESO DE LA SUMA DE AMBOS NUMEROS = $exce";

    $cuadcub = pow($sum,1.5);

    print "RAÍZ CUADRADA DEL CUBO DE LA SUMA DE AMBOS NÚMEROS = $cuadcub";

    $quint = pow($sum,0.6);

    print "RAÍZ QUINTA DEL CUBO DE LA SUMA DE AMBOS NÚMEROS = $quint";

}
?>
    
</body>
</html>