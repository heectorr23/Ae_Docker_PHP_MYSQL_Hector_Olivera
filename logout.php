<?php
    session_start();
    
    // Guardar nombre del usuario antes de destruir la sesión
    $nombre_usuario = $_SESSION["nombre"] ?? "Usuario";
    
    // Eliminar todas las variables de sesión
    session_unset();
    
    // Destruir la sesión
    session_destroy();
    
    // Iniciar una nueva sesión para el mensaje
    session_start();
    $_SESSION["mensaje_logout"] = $nombre_usuario;
    
    $page_title = "Cerrar Sesión - App HO";
    include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header text-center bg-success text-white">
                <i class="fas fa-check-circle fa-3x mb-2"></i>
                <h3>Sesión Cerrada Exitosamente</h3>
            </div>
            <div class="card-body p-5 text-center">
                <div class="alert alert-success">
                    <i class="fas fa-info-circle"></i> 
                    <strong>Hasta pronto, <?php echo htmlspecialchars($nombre_usuario); ?>!</strong><br>
                    Has cerrado sesión correctamente del sistema.
                </div>

                <div class="my-4">
                    <i class="fas fa-user-check fa-5x text-success"></i>
                </div>

                <p class="lead text-muted mb-4">
                    Tu sesión ha sido finalizada de forma segura. Gracias por usar App HO.
                </p>

                <div class="row mt-4">
                    <div class="col-md-6 mb-3">
                        <a href="login.php" class="btn btn-primary btn-lg btn-block">
                            <i class="fas fa-sign-in-alt"></i> Iniciar Sesión de Nuevo
                        </a>
                    </div>
                    <div class="col-md-6 mb-3">
                        <a href="index.php" class="btn btn-secondary btn-lg btn-block">
                            <i class="fas fa-home"></i> Ir al Inicio
                        </a>
                    </div>
                </div>

                <hr class="my-4">

                <div class="text-muted">
                    <small>
                        <i class="fas fa-shield-alt"></i> 
                        Por tu seguridad, asegúrate de cerrar todas las ventanas del navegador si estás en un equipo compartido.
                    </small>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>