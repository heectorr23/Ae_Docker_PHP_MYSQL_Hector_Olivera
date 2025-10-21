<?php
    session_start();
    $page_title = "Inicio - App HO";
    
    // Si ya está logueado, redirigir a bienvenido
    if (isset($_SESSION["user"])) {
        header("Location: bienvenido.php");
        exit;
    }
    
    include 'header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card">
            <div class="card-header text-center">
                <i class="fas fa-graduation-cap fa-2x mb-2"></i>
                <h2>Bienvenido a App HO</h2>
                <p class="mb-0">Sistema de Gestión de Usuarios - Empresa_HO</p>
            </div>
            <div class="card-body text-center p-5">
                <div class="row">
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-primary">
                            <div class="card-body">
                                <i class="fas fa-sign-in-alt fa-4x text-primary mb-3"></i>
                                <h4>¿Ya tienes cuenta?</h4>
                                <p class="text-muted">Inicia sesión para acceder a tu área personal</p>
                                <a href="login.php" class="btn btn-primary btn-lg mt-3">
                                    <i class="fas fa-sign-in-alt"></i> Iniciar Sesión
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 mb-4">
                        <div class="card h-100 border-success">
                            <div class="card-body">
                                <i class="fas fa-user-plus fa-4x text-success mb-3"></i>
                                <h4>¿Primera vez aquí?</h4>
                                <p class="text-muted">Crea una cuenta nueva de forma rápida y sencilla</p>
                                <a href="registro.php" class="btn btn-success btn-lg mt-3">
                                    <i class="fas fa-user-plus"></i> Registrarse
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-5">
                    <h4><i class="fas fa-info-circle text-info"></i> Características del Sistema</h4>
                    <div class="row mt-4">
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-shield-alt fa-3x text-primary mb-2"></i>
                            <h5>Seguro</h5>
                            <p class="text-muted">Sistema con autenticación HTTP Basic y HTTPS</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-users fa-3x text-success mb-2"></i>
                            <h5>Gestión de Usuarios</h5>
                            <p class="text-muted">Registro, login y visualización de usuarios</p>
                        </div>
                        <div class="col-md-4 mb-3">
                            <i class="fas fa-database fa-3x text-info mb-2"></i>
                            <h5>Base de Datos MySQL</h5>
                            <p class="text-muted">Datos persistentes y seguros</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 bg-light rounded">
                    <h5><i class="fas fa-server text-primary"></i> Información Técnica</h5>
                    <p class="mb-1"><strong>Servidor:</strong> Apache 2.4 + PHP 8.1</p>
                    <p class="mb-1"><strong>Base de Datos:</strong> MySQL 8.0</p>
                    <p class="mb-1"><strong>Contenedorización:</strong> Docker + Docker Compose</p>
                    <p class="mb-1"><strong>Seguridad:</strong> HTTPS + HTTP Basic Auth</p>
                    <p class="mb-0"><strong>Desarrollado por:</strong> Hector Olivera (HO)</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
