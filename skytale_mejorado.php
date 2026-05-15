<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Traspasando Matrices</title>

    <style>
        body {
            background-color: black;
            text-align: center;
            color: white;
            font-size: 25px;
        }

        table {
            background-color: white;
            margin: 20px auto;
            border-collapse: collapse;
        }

        td {
            border: 1px solid black;
            padding: 5px 10px;
        }

        header {
            font-size: 35px;
            margin: 20px;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>TRASPONIENDO MATRICES</header>

<?php

/* ------------------------------
   FUNCIONES NUEVAS AÑADIDAS
--------------------------------*/

/** Divide un mensaje en una matriz de filas x columnas */
function crearMatriz($mensaje, $filas) {
    $chars = str_split($mensaje);
    $columnas = ceil(count($chars) / $filas);

    $matriz = [];
    $indice = 0;

    for ($i = 0; $i < $filas; $i++) {
        for ($j = 0; $j < $columnas; $j++) {
            $matriz[$i][$j] = $chars[$indice] ?? ' ';
            $indice++;
        }
    }
    return $matriz;
}

/** Devuelve la matriz traspuesta */
function trasponerMatriz($matriz) {
    $filas = count($matriz);
    $columnas = count($matriz[0]);

    $traspuesta = [];

    for ($i = 0; $i < $columnas; $i++) {
        for ($j = 0; $j < $filas; $j++) {
            $traspuesta[$i][$j] = $matriz[$j][$i];
        }
    }
    return $traspuesta;
}

/** Imprime una matriz en formato tabla HTML */
function imprimirTabla($matriz) {
    echo "<table>";
    foreach ($matriz as $fila) {
        echo "<tr>";
        foreach ($fila as $celda) {
            echo "<td>$celda</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

/** Convierte una matriz en texto concatenado por filas */
function matrizAString($matriz) {
    $resultado = "";
    foreach ($matriz as $fila) {
        $resultado .= implode('', $fila) . "<br>";
    }
    return $resultado;
}

/* ------------------------------
   PROGRAMA PRINCIPAL
--------------------------------*/

$mensaje = "En un lugar de la Mancha, de cuyo nombre no quiero acordarme";
echo "<p>$mensaje</p>";

$filas = 5;

// Crear matriz original
$matriz = crearMatriz($mensaje, $filas);

// Crear matriz traspuesta
$traspuesta = trasponerMatriz($matriz);

// Mostrar mensaje traspuesto
echo "<h3>Mensaje tras la matriz traspuesta:</h3>";
echo matrizAString($traspuesta);

// Mostrar matriz original
echo "<h3>Matriz original:</h3>";
imprimirTabla($matriz);

?>
</body>
</html>
