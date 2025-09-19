
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numeros primos</title>
</head>
<body>

<h1>Numeros primos de 1 al 100</h1>

<?php

function Primos(){

    for ($i = 2; $i<=100; $i++) {

    $cont = 0;

    for ($a=1;$a<=100;$a++){
        if ($a <= $i){
            if ($i % $a ==0){
                $cont = $cont + 1;

            }
        }
    }

    if ($cont == 2){
        print $i ;
    }
}
}


?>
    
</body>
</html>


