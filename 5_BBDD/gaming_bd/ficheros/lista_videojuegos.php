<?php

    error_reporting(E_ALL);
    ini_set("display_errors",1);
    require "../sesion/conexion.php";

    //var_dump($_conexion);
    $consulta = "SELECT * FROM videojuegos ORDER BY titulo ASC";
    $res = $_conexion->query($consulta);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Document</title>
</head>
<body>
    <table width="100%" border="">
        <thead>
            <tr>
                <th>Título</th>
                <th>Desarrolladora</th>
                <th>Género</th>
                <th>Año</th>
                <th>Precio</th>
                <th>Nota</th>
                <th>PEGI</th>
            </tr>
        </thead>
        <tbody>
            <?php
                while($fila = $res->fetch_assoc()){
            ?>
            <tr>
                <td><?= $fila["titulo"] ?></td>
                <td><?= $fila["nombre_desarrolladora"] ?></td>
                <td><?= $fila["genero"] ?></td>
                <td><?= $fila["anno_lanzamiento"] ?></td>
                <td><?= $fila["precio"] ?>€</td>
                <td><?= $fila["nota"] ?></td>
                <td><?= $fila["pegi"] ?></td>
            </tr>
            <?php
                }
                //var_dump($fila);
            ?>
        </tbody>
    </table>
</body>
</html>