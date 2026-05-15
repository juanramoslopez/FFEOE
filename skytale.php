<!DOCTYPE html>
<html>
    <head>
        <header>TRASPONIENDO MATRICES</header>


        <style>


            body{
                background-color: black;
                text-align: center;
                color: white;
                font-size: 25px;
                
            }

            table{
                background-color: white;

            }
        
            
        </style>
        </head>
        <body>        
        <?php
        
$mensaje = "En un lugar de la Mancha, de cuyo nombre no quiero acordarme";
echo $mensaje;
$chars = str_split($mensaje);

$filas = 5;

$columnas = ceil(count($chars) / $filas);

$matriz = [];
$indice = 0;

for ($i = 0; $i < $filas; $i++) {
    for ($j = 0; $j < $columnas; $j++) {
       echo $matriz[$i][$j] = $chars[$indice] ?? ' ';
        $indice++;
    }
}

$traspuesta = [];

for ($i = 0; $i < $columnas; $i++) {
    for ($j = 0; $j < $filas; $j++) {
        $traspuesta[$i][$j] = $matriz[$j][$i];
    }
}
echo "<h3>Mensaje tras la matriz traspuesta:</h3>";
foreach ($traspuesta as $fila) {
    echo implode('', $fila) . "<br>";
    
}

echo "<table>";
for ($i = 0; $i < $filas; $i++) {
    echo "<tr>";
    for ($j = 0; $j < $columnas; $j++) {
        echo "<td>";
       echo $matriz[$i][$j] = $chars[$indice] ?? ' ';
        $indice++;
        echo "</td>";
        }
    echo "</tr>";
    }
echo "</table>";

?>
</body>
        
        
    
