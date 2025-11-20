<?php
$nombre = $_POST["nombre"];
$trabajo = $_POST["trabajo"];
$telefono = $_POST["telefono"];
$direccion = $_POST["direccion"];
$otras = $_POST["otras"];

$linea = $nombre . ";" . $trabajo . ";" . $telefono . ";" . $direccion . ";" . $otras . "\n";

$f = fopen("contactos.txt", "a");
fwrite($f, $linea);
fclose($f);

echo "<h2>Contacto guardado correctamente.</h2>";
echo "<a href='index.php'>Volver a la agenda virtual</a>";
?>