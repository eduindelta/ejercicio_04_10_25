<?php

$numero_dia = 2;
$nombreDelDia = "";

switch ($numero_dia) {
    case 1:
        $nombre_del_dia = "Lunes";
        break;
    case 2:
        $nombre_del_dia = "Martes";
        break;
    case 3:
        $nombre_del_dia = "Miércoles";
        break;
    case 4:
        $nombre_del_dia = "Jueves";
        break;
    case 5:
        $nombre_del_dia = "Viernes";
        break;
    case 6:
        $nombre_del_dia = "Sábado";
        break;
    case 7:
        $nombre_del_dia = "Domingo";
        break;
    default:
        $nombre_del_dia = "Número inválido";
        break;
}

echo "El día correspondiente es: " . $nombre_del_dia;

?>