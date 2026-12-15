<?php
    /**
     * Qué hace session_start()
     * 
     * 1) Inicia una sesión nueva o recupera la que ya teníamos
     * 2) Crea/Lee una cookie llamada PHPSESSID en el navegador del usuario
     * 3) Carga en el array $_SESSION los datos que guardamos en el servidor para esa sesión
     * 
     * IMPORTANTE: Lo pondremos siempre al principio de cada página que requiera de los datos de la sesión, y siempre ANTES de cualquier HTML, porque tiene que enviar la cookie PHPSESSID en las cabeceras HTTP y las cabeceras van antes que el HTML.
     * 
     */
    session_start();
    error_reporting(E_ALL);
    ini_set("display_errors",1);
    require "conexion.php";

    
    if(isset($_SESSION["usuario"])){
        header("Location: ../ficheros/index.php");
        exit();
    }
    $usuario = "";
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $usuario = $_POST["usuario"];
        $contrasena = $_POST["contrasena"];

        // Este método transforma la cadena D'Or en D\'Or
        $usuario_escapado = $_conexion->real_escape_string($usuario);

        $consulta = "SELECT * FROM usuarios WHERE usuario = '$usuario_escapado'";

        $res = $_conexion->query($consulta);

        if($res->num_rows === 0){
            $err_usuario = "El usuario no ta en la bd";
        }else{
            // fetch_assoc() nos da la fila como array asociativo: $fila["usuario"], $fila["contrasena"]...
            $fila = $res->fetch_assoc();

            /**
             * En la bbdd la contraseña está cifrada con la función password_hash().
             * password_verify() comprueba si lo que ha escrito el usuario corresponde a ese hash.
             */
            if(!password_verify($contrasena, $fila["contrasena"])){
                $err_contrasena = "Contraseña es incorrecta";
            }else{
                /**
                 * Qué es $_SESSION?
                 * 
                 * Un array asociativo que se guarda en el SERVIDOR (no en la URL ni en el navegador).
                 * Sus datos se mantienen de una página a otra mientras la sesión esté activa.
                 * Puede guardar strings, números, otros arrays..
                 */
                $_SESSION["usuario"] = $fila["usuario"];
                $_SESSION["admin"] = $fila["admin"];

                header("Location: ../ficheros/index.php");
                exit();
            }
        }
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
    <div class="container mt-5">
        <!--
        row y justify-content-center: fila centrada con flexbox
        col-md-6 y col-lg-4: especificar cuantas celdas ocupa el formulario dependiendo del tipo de pantalla
        -->
        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <h1 class="text-center mb-4">Metacritic</h1>
                <?php
                if(isset($_GET["registrado"])){
                ?>
                <div class="alert alert-success">
                    <?= "Registro completado correctamente" ?>
                </div>
                <?php
                }
                ?>
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($usuario) ?>">
                        <?php
                            if(isset($err_usuario)) echo "<div class='text-danger'>$err_usuario</div>";
                        ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Contraseña</label>
                        <input type="text" name="contrasena" class="form-control" value="">
                        <?php
                            if(isset($err_contrasena)) echo "<div class='text-danger'>$err_contrasena</div>";
                        ?>
                    </div>
                    <input class="btn btn-success w-100" type="submit" value="Inicio sesión">
                </form>
                <p class="mt-3 text-center">¿No tienes cuenta?</p>
                <a href="registro.php" class="btn btn-outline-dark w-100">Regístrate</a>
            </div>
        </div>
    </div>
</body>
</html>