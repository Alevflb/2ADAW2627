<?php
session_start(); // Para poder tocar la sesión, primero hay que recuperarla
$_SESSION = [];  // Vaciamos el array de la sesión
session_destroy(); // Borramos los datos de la sesión en el servidor
header("Location: login.php");
exit();