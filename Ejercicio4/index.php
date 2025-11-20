<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Ejercicio 4 - Rubén</title>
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

    <h2>Agenda Virtual PHP</h2>
    <h1>Contactos</h1>
    <p>Para guardar presione el botón</p>

    <form action="guardar.php" method="POST">
        Nombre:<input type="text" name="nombre"><br><br>
        Trabajo:<input type="text" name="trabajo"><br><br>
        Telefono:<input type="text" name="telefono"><br><br>
        Dirección:<input type="text" name="direccion"><br><br>
        Otras:<input type="text" name="otras"><br><br>
        <input type="submit" value="Guardar!">
        <input type="reset" value="Reset">
    </form><br>

    <a href="buscar.php">Buscar contacto</a>

</body>

</html>