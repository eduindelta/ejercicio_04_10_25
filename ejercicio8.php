<?php

$precio_original = 120;
$descuento = 0;

if ($precio_original > 100) 
    $descuento = $precio_original * 0.15;
elseif ($precio_original >= 50 && $precio_original <= 100)
    $descuento = $precio_original * 0.05;


$precio_final = $precio_original - $descuento;

echo "Precio Original: $" . $precio_original . "\n";
echo "Descuento: $" . $descuento . "\n";
echo "Precio Final: $" . $precio_final;

?>