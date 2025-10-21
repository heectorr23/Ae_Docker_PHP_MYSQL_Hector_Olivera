<?php
    session_start();
    $page_title = "Bienvenido - App HO";
    
    // Verificar si el usuario está logueado
    if (!isset($_SESSION["user"])) {
        header('Location: login.php');
        exit;
    }
    
    include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <?php
            if (isset($_SESSION["mensaje"])){
                echo $_SESSION["mensaje"];
                unset($_SESSION["mensaje"]);
            }
        ?>
        
        <div class="card">
            <div class="card-header text-center">
                <i class="fas fa-home fa-2x mb-2"></i>
                <h3>Panel de Control</h3>
            </div>
            <div class="card-body p-5">
                <div class="text-center mb-4">
                    <div class="display-4 mb-3">
                        <i class="fas fa-user-circle text-primary"></i>
                    </div>
                    <h2>¡Bienvenido/a, <span class="text-primary"><?php echo $_SESSION["nombre"]; ?></span>!</h2>
                    <p class="lead text-muted">Has iniciado sesión exitosamente en el sistema</p>
                    <span class="badge badge-primary badge-user">
                        <i class="fas fa-user"></i> Usuario: <?php echo $_SESSION["user"]; ?>
                    </span>
                </div>

                <hr class="my-4">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <div class="card border-primary h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-users fa-4x text-primary mb-3"></i>
                                <h4>Ver Usuarios</h4>
                                <p class="text-muted">Consulta el listado completo de todos los usuarios registrados en el sistema</p>
                                <a href="listado.php" class="btn btn-primary">
                                    <i class="fas fa-list"></i> Ver Listado
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 mb-3">
                        <div class="card border-danger h-100">
                            <div class="card-body text-center">
                                <i class="fas fa-sign-out-alt fa-4x text-danger mb-3"></i>
                                <h4>Cerrar Sesión</h4>
                                <p class="text-muted">Sal de forma segura del sistema cuando termines de trabajar</p>
                                <a href="logout.php" class="btn btn-danger">
                                    <i class="fas fa-sign-out-alt"></i> Cerrar Sesión
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mt-4">
                    <h5><i class="fas fa-info-circle"></i> Información del Sistema</h5>
                    <p class="mb-1"><strong>Fecha de acceso:</strong> <?php echo date('d/m/Y H:i:s'); ?></p>
                    <p class="mb-0"><strong>Estado:</strong> <span class="text-success">Sesión activa</span></p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>