<?php
    session_start();
    $page_title = "Registro - App HO";
    
    // Si ya está logueado, redirigir a bienvenido
    if (isset($_SESSION["user"])) {
        header("Location: bienvenido.php");
        exit;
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
                <form method="post" action="registro.php" id="formRegistro">
                    <div class="form-group">
                        <label for="txtNombre"><i class="fas fa-id-card"></i> Nombre:</label>
                        <input type="text" class="form-control" id="txtNombre" placeholder="Introduce tu nombre" name="txtNombre" required>
                    </div>

                    <div class="form-group">
                        <label for="txtApellidos"><i class="fas fa-id-card"></i> Apellidos:</label>
                        <input type="text" class="form-control" id="txtApellidos" placeholder="Introduce tus apellidos" name="txtApellidos" required>
                    </div>

                    <div class="form-group">
                        <label for="txtUser"><i class="fas fa-user"></i> Usuario:</label>
                        <input type="text" class="form-control" id="txtUser" placeholder="Elige un nombre de usuario" name="txtUser" required>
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
