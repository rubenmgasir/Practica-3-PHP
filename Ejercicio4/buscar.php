<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Buscar Contacto</title>
    <style>
        body {
            font-family: Arial;
        }

        a {
            color: red;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <h1>Buscar Contacto</h1>

    <form method="GET" action="buscar.php">
        Nombre del contacto:<br>
        <input type="text" name="nombre">
        <input type="submit" value="Buscar">
    </form>


    <?php
    if (isset($_GET["nombre"])) {
        $buscado = strtolower($_GET["nombre"]);
        $encontrado = false;

        if (file_exists("contactos.txt")) {
            $lineas = file("contactos.txt");

            for ($i = 0; $i < count($lineas); $i++) {
                $linea = trim($lineas[$i]);
                $campos = array();
                $temp = "";

                for ($j = 0; $j < strlen($linea); $j++) {
                    if ($linea[$j] == ';') {
                        $campos[] = $temp;
                        $temp = "";
                    } else {
                        $temp .= $linea[$j];
                    }
                }
                $campos[] = $temp;

                if (strtolower($campos[0]) == $buscado) {
                    echo "<h2>Contacto Encontrado</h2>";
                    echo "Nombre: " . $campos[0] . "<br>";
                    echo "Trabajo: " . $campos[1] . "<br>";
                    echo "Telefon: " . $campos[2] . "<br>";
                    echo "Dirección: " . $campos[3] . "<br>";
                    echo "Otras: " . $campos[4] . "<br>";
                    $encontrado = true;
                    break;
                }
            }
        }
        if (!$encontrado) {
            echo "<p>No existe ese contacto.</p>";
        }
    }
    ?>
    <br>
    <a href="index.php">Volver a la agenda</a>
</body>

</html>