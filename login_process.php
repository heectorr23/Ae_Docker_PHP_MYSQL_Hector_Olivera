<?php
    session_start();
    
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $user = trim($_POST["txtUser"] ?? '');
        $pass = $_POST["txtPass"] ?? '';

        if (empty($user)) {
            $_SESSION["mensaje"] = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> El usuario es obligatorio</div>';
            header('Location: login.php');
            exit;
        }

        if (empty($pass)) {
            $_SESSION["mensaje"] = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> La contraseña es obligatoria</div>';
            header('Location: login.php');
            exit;
        }

        $pass_hash = md5($pass);

        try {
            require 'Conexion_DB.php';
            $sql_select_registro = "SELECT * FROM usuarios WHERE user = ? AND pass = ?";
            
            $statement = $mysqli->prepare($sql_select_registro);
            $statement->bind_param('ss', $user, $pass_hash);
            $statement->execute();
          
            $obj_usuario = $statement->get_result()->fetch_object();

            $statement->close();
            $mysqli->close();
            
            if ($obj_usuario) {
                $_SESSION["user"] = $obj_usuario->user;
                $_SESSION["nombre"] = $obj_usuario->nombre;
                $_SESSION["apellidos"] = $obj_usuario->apellidos;
                $_SESSION["mensaje"] = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ¡Bienvenido/a, ' . $obj_usuario->nombre . '!</div>';
                header('Location: bienvenido.php');
                exit;
            } else {
                $_SESSION["mensaje"] = '<div class="alert alert-danger"><i class="fas fa-times-circle"></i> Usuario o contraseña incorrectos</div>';
                header('Location: login.php');
                exit;
            }
        } catch (mysqli_sql_exception $e) {
            $_SESSION["mensaje"] = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Error en el sistema: ' . $e->getMessage() . '</div>';
            header('Location: login.php');
            exit;
        }
    } else {
        header('Location: login.php');
        exit;
    }
?>