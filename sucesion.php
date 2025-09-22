<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sucesión de Números Triangulares</title>
</head>
<body>
    <h1>Generar Sucesión de Números Triangulares</h1>
    <form action="./sucesion.php" method="POST">
        <label for="limite">Introduce el número límite:</label>
        <input type="number" name="limite" id="limite" required>
        <button type="submit">Generar Sucesión</button>
    </form>

    <?php
    if (isset($_POST['limite'])) {
        // Obtener el límite introducido por el usuario
        $limite = (int)$_POST['limite'];

        // Inicializar un array para almacenar los números triangulares
        $sucesion = [];

        // Calcular los números triangulares
        $n = 1;  // Empezamos con la primera posición
        while (true) {
            // Calcular el número triangular
            $numero_triangulante = $n * ($n + 1) / 2;

            // Si el número triangular supera el límite, paramos
            if ($numero_triangulante > $limite) {
                break;
            }

            // Agregar el número a la sucesión
            $sucesion[] = $numero_triangulante;

            // Aumentar la posición en la sucesión
            $n++;
        }

        // Mostrar los números triangulares
        echo "Sucesión de números triangulares hasta $limite: ";
        echo implode(", ", $sucesion);
    }
    ?>
</body>
</html>
