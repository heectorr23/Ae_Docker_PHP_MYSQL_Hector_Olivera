<?php
    session_start();
    $page_title = "Iniciar Sesión - App HO";
    
    // Si ya está logueado, redirigir a bienvenido
    if (isset($_SESSION["user"])) {
        header("Location: bienvenido.php");
        exit;
    }
    
    include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header text-center">
                <i class="fas fa-sign-in-alt fa-2x mb-2"></i>
                <h3>Iniciar Sesión</h3>
            </div>
            <div class="card-body p-4">
                <?php
                    if (isset($_SESSION["mensaje"])){
                        echo $_SESSION["mensaje"];
                        unset($_SESSION["mensaje"]);
                    }
                ?>
                
                <form method="post" action="login_process.php">
                    <div class="form-group">
                        <label for="txtUser"><i class="fas fa-user"></i> Usuario:</label>
                        <input type="text" class="form-control" id="txtUser" placeholder="Introduce tu usuario" name="txtUser" required>
                    </div>

                    <div class="form-group">
                        <label for="txtPass"><i class="fas fa-lock"></i> Contraseña:</label>
                        <input type="password" class="form-control" id="txtPass" placeholder="Introduce tu contraseña" name="txtPass" required>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block btn-lg">
                        <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                    </button>
                </form>

                <hr>

                <div class="text-center">
                    <p class="mb-2">¿No tienes cuenta?</p>
                    <a href="registro.php" class="btn btn-success btn-block">
                        <i class="fas fa-user-plus"></i> Crear Cuenta Nueva
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>