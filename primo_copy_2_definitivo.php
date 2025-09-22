<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Números primos del 1 al 100</title>
    <style>
        body {
            font-family: sans-serif;
            background-color: #f0f0f0;
            padding: 20px;
            text-align: center;
        }

        .contenedor {
            background-color: white;
            padding: 20px;
            border-radius: 10px;
            display: inline-block;
        }

        li {
            display: inline-block;
            margin: 5px;
            padding: 8px;
            background-color: #3498db;
            color: white;
            border-radius: 4px;
        }
    </style>
</head>
<body>

    <h1>Números primos del 1 al 100</h1>

    <div class="contenedor">
        <?php
            function mostrarPrimos($numero = 100) {
                for ($i = 1; $i <= $numero; $i++) {
                    $esPrimo = true;

                    if ($i <= 1) {
                        $esPrimo = false;
                    } else {
                        for ($j = 2; $j < $i; $j++) {
                            if ($i % $j == 0) {
                                $esPrimo = false;
                                break;
                            }
                        }
                    }

                    if ($esPrimo == true) {
                        echo "<li>$i</li>";
                    }
                }
            }

            mostrarPrimos();
        ?>
    </div>

</body>
</html>