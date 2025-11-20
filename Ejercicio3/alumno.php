<?php

$nombre = $_POST["nombre"];
$telefono = $_POST["telefono"];
$mostrar = $_POST["mostrar"];
$ensenanza = $_POST["ensenanza"];
$matriculado = $_POST["matriculado"];

$texto = "El alumno $nombre, con teléfono $telefono, $matriculado en un $ensenanza." . PHP_EOL;

if ($mostrar == "pantalla") {
    echo $texto;
} else {

    $f = fopen("datos.txt", "a");
    fwrite($f, $texto);
    fclose($f);

    echo "Datos guardados<br>";
    echo "<a href='mostrar_datos.php'>Mostrar archivo</a>";
}

?>