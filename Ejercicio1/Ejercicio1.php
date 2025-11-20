<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Ejercicio 1 - Rubén</title>
    <style>
        form {
            background: #e6e6ff;
            border: 2px solid blue;
            margin: 10px;
        }
    </style>
</head>

<body>
    <form method="post">
        <h3>Formulario</h3>
        <p>Escriba el alto y ancho (0 < números < 100) y mostraré un rectangulo de estrellas de ese tamaño.</p>
                Ancho: <input type="number" name="ancho" min="1" max="100"><br><br>
                Alto: <input type="number" name="alto" min="1" max="100"><br><br>
                <input type="submit" value="Dibujar">
                <input type="reset" value="Borrar">
    </form>

    <?php

    $ancho = $_POST['ancho'];
    $alto = $_POST['alto'];

    if ($ancho >= 1 && $ancho <= 100 && $alto >= 1 && $alto <= 100) {
        print "<p>Alto: $alto</p>";
        print "<p>Ancho: $ancho</p>";
    }

    for ($i = 1; $i <= $alto; $i++) {
        for ($j = 1; $j <= $ancho; $j++) {
            print "*";
        }
        print "<br>";
    }

    ?>
</body>

</html>