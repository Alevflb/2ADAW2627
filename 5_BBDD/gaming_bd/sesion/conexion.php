<?php

$_host = "localhost";
$_user = "MEDAC";
$_pass = "MEDAC";
$_bd = "gaming_bd";

/**
 * Hacemos que mysqli lance una excepción si algo falla (si la consulta está mal escrita, si no existe la tabla..)
 */
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

/**
 * new mysqli(...) crea un OBJETO que representa la conexión. Con ese objeto lanzaremos las consultas a la bbdd
 * 
 */
$_conexion = new mysqli($_host, $_user, $_pass, $_bd);

// Para que las tildes y las eñes se lean y se guarden bien, vamos a setearlas
$_conexion->set_charset("utf8mb4");
?>