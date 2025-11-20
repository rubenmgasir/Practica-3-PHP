<?php
$lineas = file("datos.txt");

for ($i = 0; $i < count($lineas); $i++) {
    echo $lineas[$i] . "<br>";
}
?>