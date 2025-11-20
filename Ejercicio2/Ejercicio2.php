<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1" />
    <title>Ejercicio 2 - Rubén</title>
</head>

<body>
    <?php

    $j1dado1 = rand(1, 6);
    $j1dado2 = rand(1, 6);
    $j1dado3 = rand(1, 6);
    $j1dado4 = rand(1, 6);
    $j1dado5 = rand(1, 6);


    $j2dado1 = rand(1, 6);
    $j2dado2 = rand(1, 6);
    $j2dado3 = rand(1, 6);
    $j2dado4 = rand(1, 6);
    $j2dado5 = rand(1, 6);

    $conjunto1 = ($j1dado1 + $j1dado2 + $j1dado3 + $j1dado4 + $j1dado5);
    $conjunto2 = ($j2dado1 + $j2dado2 + $j2dado3 + $j2dado4 + $j2dado5);

    print "<p> <h1>Jugador 1</h1>";
    print "<img src='img/$j1dado1.jpg' height=140>";
    print "<img src='img/$j1dado2.jpg' height=140>";
    print "<img src='img/$j1dado3.jpg' height=140>";
    print "<img src='img/$j1dado4.jpg' height=140>";
    print "<img src='img/$j1dado5.jpg' height=140>";
    print "</p>";


    print "<p> <h1>Jugador 2</h1>";
    print "<img src='img/$j2dado1.jpg' height=140>";
    print "<img src='img/$j2dado2.jpg' height=140>";
    print "<img src='img/$j2dado3.jpg' height=140>";
    print "<img src='img/$j2dado4.jpg' height=140>";
    print "<img src='img/$j2dado5.jpg' height=140>";
    print "</p>";

    print "<p> <h1>Resultado</h1>";

    if ($conjunto1 > $conjunto2) {
        print "En conjunto, ha ganado el Jugador 1.";
    }

    if ($conjunto1 < $conjunto2) {
        print "En conjunto, ha ganado el Jugador 2.";
    }

    if ($conjunto1 == $conjunto2) {
        print "Empate.";
    }

    ?>
</body>

</html>