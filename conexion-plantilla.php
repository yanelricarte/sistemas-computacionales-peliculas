<?php
// PLANTILLA. Se copia como conexion.php y se completan los 4 datos.
// conexion.php NO se sube al repositorio: está en el .gitignore.
mysqli_report(MYSQLI_REPORT_OFF);  // los errores los manejamos en cada página

$host    = 'localhost';
$usuario = 'root';
$clave   = '';
$base    = 'cartelera';

$conexion = mysqli_connect($host, $usuario, $clave, $base);
if (!$conexion) {
    die('Error de conexión: ' . mysqli_connect_error());
}
