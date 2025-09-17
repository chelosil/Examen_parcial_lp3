<?php
/* Conexión PHP con MySQL - Versión Mejorada */
$host = 'localhost';
$vuser = 'root';
$vpass = '';
$vbd = 'parcial_lp3';

// Intentar conectar con MySQLi
$conexion = mysqli_connect($host, $vuser, $vpass, $vbd);

// Verificar si la conexión falló
if (!$conexion) {
    die('Error de conexión MySQL: ' . mysqli_connect_error());
}

// Establecer charset
mysqli_set_charset($conexion, 'utf8');
?>