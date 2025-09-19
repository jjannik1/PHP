
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Numeros primos</title>
</head>
<body>

<h1>Numeros primos</h1>

<p>Introduce el numero que quieres para sacar los numeros primos empezando del 1</p>

<form action="prueba.php" method="POST">
    <label for="primo">Numero:</label>
    <input type="text" name="primo" min="1">
        
</form>


<br><br>

<?php

if (isset($_POST['primo'])){


    $primo = $_POST['primo'];

    if (is_numeric($primo)){
        for ($i = 2; $i<=$primo; $i++) {

            $cont = 0;

            for ($a=1;$a<=$primo;$a++){
                if ($a <= $i){
                    if ($i % $a ==0){
                        $cont = $cont + 1;

                    }
                }
        }   

            if ($cont == 2){
            print $i ;
            print "\n";
            }
        }
    }

    else {
        echo "No es un numero entero";
    }

}



?>
    
</body>
</html>


