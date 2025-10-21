<?php
    session_start();
    $page_title = "Listado de Usuarios - App HO";
    
    // Verificar si el usuario está logueado
    if (!isset($_SESSION["user"])) {
        header('Location: login.php');
        exit;
    }
    
    include 'header.php';
?>

<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header text-center">
                <i class="fas fa-users fa-2x mb-2"></i>
                <h3>Listado de Usuarios Registrados</h3>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-hover table-striped">
                        <thead>
                            <tr>
                                <th><i class="fas fa-hashtag"></i> ID</th>
                                <th><i class="fas fa-user"></i> Nombre</th>
                                <th><i class="fas fa-user"></i> Apellidos</th>
                                <th><i class="fas fa-at"></i> Usuario</th>
                                <th><i class="fas fa-calendar"></i> Fecha de Registro</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                try {
                                    require 'Conexion_DB.php';
                                    mysqli_report(MYSQLI_REPORT_ALL ^ MYSQLI_REPORT_INDEX);

                                    $statement = $mysqli->prepare('SELECT id, nombre, apellidos, user, reg_date FROM usuarios ORDER BY id DESC');
                                    $statement->execute();
                                    $result = $statement->get_result();

                                    if ($result->num_rows > 0) {
                                        while ($usuario = $result->fetch_object()) {
                                            echo "<tr>";
                                            echo '<td><strong>' . $usuario->id . '</strong></td>';
                                            echo '<td>' . htmlspecialchars($usuario->nombre) . '</td>';
                                            echo '<td>' . htmlspecialchars($usuario->apellidos) . '</td>';
                                            echo '<td><span class="badge badge-primary">' . htmlspecialchars($usuario->user) . '</span></td>';
                                            echo '<td><small>' . date('d/m/Y H:i', strtotime($usuario->reg_date)) . '</small></td>';
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo '<tr><td colspan="5" class="text-center text-muted"><i class="fas fa-info-circle"></i> No hay usuarios registrados</td></tr>';
                                    }

                                    $statement->close();
                                    $mysqli->close();
                                } catch (mysqli_sql_exception $e) {
                                    echo '<tr><td colspan="5" class="text-center text-danger"><i class="fas fa-exclamation-triangle"></i> Error: ' . $e->getMessage() . '</td></tr>';
                                }
                            ?>
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 text-center">
                    <a href="bienvenido.php" class="btn btn-primary">
                        <i class="fas fa-arrow-left"></i> Volver al Panel
                    </a>
                </div>

                <div class="alert alert-info mt-4">
                    <h5><i class="fas fa-info-circle"></i> Información</h5>
                    <p class="mb-0">Este listado muestra todos los usuarios registrados en el sistema, ordenados del más reciente al más antiguo.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>