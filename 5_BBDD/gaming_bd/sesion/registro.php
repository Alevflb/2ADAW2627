<?php
    error_reporting(E_ALL);
    ini_set("display_errors",1);
    require "conexion.php";

    /**
     * El usuario tenga de 3 a 20 caracteres (obligatorio)
     * La contraseña debe tener al menos una mayúscula. Debe contener al menos una minúscula Puede contener caracteres alfanuméricos y caracteres especiales pero NO saltos de línea. Debe tener de 4 a 8 caracteres. (obligatorio)
     * Repetir contraseña debe ser exactamente la misma que contraseña (obligatorio)
     * 
     * Para el formulario: 
     *      El nombre de usuario debe de guardarse para el siguiente intento de registro PERO NO LA CONTRASEÑA NI EL REPETIR CONTRASEÑA.
     *      Si se marca el ser admin, debe quedarse marcado para el siguiente intento de registro.
     */

    $tmp_usuario = "";
    $tmp_admin = 0;
    
    if($_SERVER["REQUEST_METHOD"] == "POST"){
        $tmp_usuario = $_POST["usuario"] ?? "";
        $tmp_contrasena = $_POST["contrasena"] ?? "";
        $tmp_repetir = $_POST["repetir"] ?? "";

        $tmp_admin = isset($_POST["admin"]) ? 1 : 0;

        if($tmp_usuario == ""){
            $err_usuario = "El usuario es obligarorio";
        }elseif(!preg_match("/^\w{3,20}$/",$tmp_usuario)){
            $err_usuario = "El usuario debe tener entre 3 y 20 caracteres alfanuméricos";
        }else{
            /**
             * real_escape_string() "escapa" las comillas: si alguien escrio D'Or lo convierte en D\'Or para que no rompa la consulta
             */
            $usuario_escapado = $_conexion->real_escape_string($tmp_usuario);

            // siempre que metamos una variable de tipo STRING en una consulta, hay que ponerla entre comillas simples
            $consulta = "SELECT * FROM usuarios WHERE usuario = '$usuario_escapado'";

            $res = $_conexion->query($consulta);
            
            if($res->num_rows > 0){
                $err_usuario = "Ese nombre de usuario ya existe melón";
            }else{
                $usuario = $tmp_usuario;
            }

        }

        if($tmp_contrasena == ""){
            $err_contrasena = "La pass es obligatoria";
        }elseif(!preg_match("/^(?=.*[A-Z])(?=.*[a-z])[A-Za-z0-9!?#_-]{4,8}$/", $tmp_contrasena)){
            $err_contrasena = "Contraseña incorrecta. Debe tener de 4 a 8 caracteres, una mayúscula, una minúsucula, y puede contener alfanuméricos y !#_-";
        }else{
            $contrasena = $tmp_contrasena;
        }

        if($tmp_repetir == ""){
            $err_repetir = "Repite al contraseña";
        }elseif($tmp_repetir != $tmp_contrasena){
            $err_repetir = "Las contraseñas no coinciden";
        }else{
            $repetir = $tmp_repetir;
        }

        if(isset($usuario, $contrasena, $repetir)){

        $contrasena_cifrada = password_hash($contrasena, PASSWORD_DEFAULT);

        $consulta = "INSERT INTO usuarios (usuario, contrasena, admin) VALUES ('$usuario_escapado','$contrasena_cifrada', $tmp_admin)";

        $_conexion->query($consulta);

        header("Location: login.php?registrado=1");
        exit();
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
                <h1 class="text-center mb-4">Crear cuenta</h1>
                <form action="" method="post">
                    <div class="mb-3">
                        <label class="form-label">Usuario</label>
                        <input type="text" name="usuario" class="form-control" value="<?= htmlspecialchars($tmp_usuario) ?>">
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
                    <div class="mb-3">
                        <label class="form-label">Repetir contraseña</label>
                        <input type="text" name="repetir" class="form-control" value="">
                        <?php
                            if(isset($err_repetir)) echo "<div class='text-danger'>$err_repetir</div>";
                        ?>
                    </div>
                    <div class="mb-3">
                        <input type="checkbox" name="admin" class="form-check-input" <?php echo ($tmp_admin == 1) ? "checked" : "" ?>>
                        <label class="form-label">¿Eres admin?</label>
                    </div>
                    <input class="btn btn-success w-100" type="submit" value="Registrarse">
                </form>
                <p class="mt-3 text-center">¿Ya tienes cuenta?</p>
                <a href="login.php" class="btn btn-outline-dark w-100">Iniciar sesión</a>
            </div>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
</body>
</html>