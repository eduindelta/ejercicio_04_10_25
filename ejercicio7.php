<?php

$usuario_guardado = "miUsuario";
$contraseña_guardada = "pass123";

$usuario_ingresado = "miUsuario";
$contraseña_ingresada = "pass123";

if ($usuario_ingresado == $usuario_guardado && $contraseña_ingresada == $contraseña_guardada) 
    echo "Acceso concedido";
else 
    echo "Acceso denegado";


?>