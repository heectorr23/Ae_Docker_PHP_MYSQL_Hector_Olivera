<?php
    session_start();
    $page_title = "Registro - App HO";
    
    // Si ya está logueado, redirigir a bienvenido
    if (isset($_SESSION["user"])) {
        header("Location: bienvenido.php");
        exit;
    }

    $mensaje = "";
    $tipo_mensaje = "";

    // Procesar el formulario si se envió
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nombre = trim($_POST["txtNombre"] ?? '');
        $apellidos = trim($_POST["txtApellidos"] ?? '');
        $user = trim($_POST["txtUser"] ?? '');
        $pass = $_POST["txtPass"] ?? '';
        $pass2 = $_POST["txtPass2"] ?? '';

        // Validaciones
        if (empty($nombre)) {
            $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> El nombre es obligatorio</div>';
            $tipo_mensaje = "error";
        } elseif (empty($apellidos)) {
            $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Los apellidos son obligatorios</div>';
            $tipo_mensaje = "error";
        } elseif (empty($user)) {
            $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> El usuario es obligatorio</div>';
            $tipo_mensaje = "error";
        } elseif (empty($pass)) {
            $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> La contraseña es obligatoria</div>';
            $tipo_mensaje = "error";
        } elseif ($pass !== $pass2) {
            $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Las contraseñas no coinciden</div>';
            $tipo_mensaje = "error";
        } else {
            try {
                require 'Conexion_DB.php';
                $pass_hash = md5($pass);
                
                $sql_anadir_registro = "INSERT INTO usuarios (nombre, apellidos, user, pass) VALUES (?, ?, ?, ?)";
                $statement = $mysqli->prepare($sql_anadir_registro);
                $statement->bind_param('ssss', $nombre, $apellidos, $user, $pass_hash);
                $statement->execute();
                $statement->close();
                $mysqli->close();

                $_SESSION["user"] = $user;
                $_SESSION["nombre"] = $nombre;
                $_SESSION["mensaje"] = '<div class="alert alert-success"><i class="fas fa-check-circle"></i> ¡Registro exitoso! Bienvenido, ' . $nombre . '</div>';
                header('Location: bienvenido.php');
                exit;
            } catch (mysqli_sql_exception $e) {
                if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                    $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> El usuario ya existe. Por favor, elige otro nombre de usuario.</div>';
                } else {
                    $mensaje = '<div class="alert alert-danger"><i class="fas fa-exclamation-triangle"></i> Error al registrar: ' . $e->getMessage() . '</div>';
                }
                $tipo_mensaje = "error";
            }
        }
    }

    include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header text-center">
                <i class="fas fa-user-plus fa-2x mb-2"></i>
                <h3>Crear Cuenta Nueva</h3>
            </div>
            <div class="card-body p-4">
                <?php if (!empty($mensaje)) echo $mensaje; ?>
                
                <form method="post" action="registro.php" id="formRegistro">
                    <div class="form-group">
                        <label for="txtNombre"><i class="fas fa-id-card"></i> Nombre:</label>
                        <input type="text" class="form-control" id="txtNombre" placeholder="Introduce tu nombre" name="txtNombre" value="<?php echo isset($nombre) ? htmlspecialchars($nombre) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="txtApellidos"><i class="fas fa-id-card"></i> Apellidos:</label>
                        <input type="text" class="form-control" id="txtApellidos" placeholder="Introduce tus apellidos" name="txtApellidos" value="<?php echo isset($apellidos) ? htmlspecialchars($apellidos) : ''; ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="txtUser"><i class="fas fa-user"></i> Usuario:</label>
                        <input type="text" class="form-control" id="txtUser" placeholder="Elige un nombre de usuario" name="txtUser" value="<?php echo isset($user) ? htmlspecialchars($user) : ''; ?>" required>
                        <small class="form-text text-muted">Será tu identificador único en el sistema</small>
                    </div>

                    <div class="form-group">
                        <label for="txtPass"><i class="fas fa-lock"></i> Contraseña:</label>
                        <input type="password" class="form-control" id="txtPass" placeholder="Elige una contraseña segura" name="txtPass" required>
                    </div>

                    <div class="form-group">
                        <label for="txtPass2"><i class="fas fa-lock"></i> Repetir Contraseña:</label>
                        <input type="password" class="form-control" id="txtPass2" placeholder="Repite la contraseña" name="txtPass2" required>
                    </div>

                    <button type="submit" class="btn btn-success btn-block btn-lg">
                        <i class="fas fa-user-plus"></i> Crear Cuenta
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <p class="mb-2">¿Ya tienes cuenta?</p>
                    <a href="login.php" class="btn btn-primary btn-block">
                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('formRegistro').addEventListener('submit', function(e) {
    var pass = document.getElementById('txtPass').value;
    var pass2 = document.getElementById('txtPass2').value;
    
    if (pass !== pass2) {
        e.preventDefault();
        alert('Las contraseñas no coinciden. Por favor, verifica e intenta de nuevo.');
        return false;
    }
});
</script>

<?php include 'footer.php'; ?>