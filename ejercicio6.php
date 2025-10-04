<?php

$edad = 60;

if ($edad <= 12) 
    echo "Es un niño.";
elseif ($edad >= 13 && $edad <= 17) 
    echo "Es un adolescente.";
elseif ($edad >= 18 && $edad <= 64) 
    echo "Es un adulto.";
else 
    echo "Es un adulto mayor.";


?>