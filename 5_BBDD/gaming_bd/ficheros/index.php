<?php
    session_start();
    error_reporting(E_ALL);
    ini_set("display_errors",1);
//print_r($_SESSION);

// Un titulo que ponga "Bienvenid@ <nombre_usuario> (poner ADMIN en caso en el que lo sea)"
// "Bienvenid@ MaikelEingel ADMIN
// un enlace para ir a lista_videojuegos.php
// Otro para ir a logout.php

    if(!isset($_SESSION["usuario"])){
        header("Location: ../sesion/login.php");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

</head>
<body>
    <div class="container text-center mt-5">
        <h1>Metacritic</h1>
        <p class="lead">Bienvenid@ <?= $_SESSION["usuario"] ?>
        <?php
            if($_SESSION["admin"] == 1){
        ?>
            <span class="badge bg-warning text-dark">ADMIN</span>
        <?php
            }
        ?>
        </p>

        <div class="d-grid gap-3 col-md-6 mx-auto mt-4">

            <?php
            if($_SESSION["admin"] == 1){
            ?>
                <a href="nuevo_videojuego.php" class="btn btn-success btn-lg">Nuevo videojuego</a>

            <?php
            }
            ?>

            <a href="lista_videojuegos.php" class="btn btn-primary btn-lg">Catálogo de videojuegos</a>
            <a href="../sesion/logout.php" class="btn btn-danger btn-lg">Cerrar sesión</a>
        </div>
    </div>
</body>
</html>