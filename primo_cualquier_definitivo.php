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
            list-style-type: none;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<body>

    <h1>Números primos</h1>

    <div class="container">
        <form method="POST">
            <label for="numero">Introduce un número:</label>
            <input type="number" id="numero" name="numero" min="1" required>
            <input type="submit" value="Mostrar" name="submit">
        </form>
    </div>

    <div class="contenedor">
        <ul>
        <?php
            function mostrarPrimos($numero) {
                for ($i = 2; $i <= $numero; $i++) {
                    $esPrimo = true;
                    for ($j = 2; $j < $i; $j++) {
                        if ($i % $j == 0) {
                            $esPrimo = false;
                            break;
                        }
                    }
                    if ($esPrimo) {
                        echo "<li>$i</li>";
                    }
                }
            }

            if (isset($_POST['numero'])) {
                $numero = $_POST['numero'];
                mostrarPrimos($numero);
            }
        ?>
        </ul>
    </div>

</body>
</html>
