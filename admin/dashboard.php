<?php
session_start();
require_once '../config/database.php';

// Verificar si está logueado
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$pdo = getConnection();

// Obtener estadísticas
$stats = [];

// Total de PQRS
$stmt = $pdo->query("SELECT COUNT(*) as total FROM pqrs");
$stats['total'] = $stmt->fetch()['total'];

// PQRS por estado
$stmt = $pdo->query("SELECT estado, COUNT(*) as count FROM pqrs GROUP BY estado");
$stats['por_estado'] = $stmt->fetchAll();

// PQRS por tipo
$stmt = $pdo->query("SELECT tipo, COUNT(*) as count FROM pqrs GROUP BY tipo");
$stats['por_tipo'] = $stmt->fetchAll();

// PQRS del mes actual
$stmt = $pdo->query("SELECT COUNT(*) as count FROM pqrs WHERE MONTH(fecha_recepcion) = MONTH(CURRENT_DATE()) AND YEAR(fecha_recepcion) = YEAR(CURRENT_DATE())");
$stats['mes_actual'] = $stmt->fetch()['count'];

// PQRS pendientes (recibido, en_revision, en_proceso)
$stmt = $pdo->query("SELECT COUNT(*) as count FROM pqrs WHERE estado IN ('recibido', 'en_revision', 'en_proceso')");
$stats['pendientes'] = $stmt->fetch()['count'];

// PQRS recientes
$stmt = $pdo->query("SELECT p.*, c.nombre as categoria_nombre FROM pqrs p LEFT JOIN categorias c ON p.categoria_id = c.id ORDER BY p.fecha_recepcion DESC LIMIT 10");
$pqrs_recientes = $stmt->fetchAll();

function getEstadoText($estado) {
    $estados = [
        'recibido' => 'Recibido',
        'en_revision' => 'En Revisión',
        'en_proceso' => 'En Proceso',
        'resuelto' => 'Resuelto',
        'cerrado' => 'Cerrado'
    ];
    return $estados[$estado] ?? $estado;
}

function getTipoText($tipo) {
    $tipos = [
        'peticion' => 'Petición',
        'queja' => 'Queja',
        'reclamo' => 'Reclamo',
        'sugerencia' => 'Sugerencia'
    ];
    return $tipos[$tipo] ?? $tipo;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistema PQRS</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Custom CSS -->
    <link href="../assets/css/style.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="dashboard.php">
                <i class="fas fa-tachometer-alt me-2"></i>
                Panel Administrativo
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="pqrs.php">
                            <i class="fas fa-clipboard-list me-1"></i>PQRS
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="categorias.php">
                            <i class="fas fa-tags me-1"></i>Categorías
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="usuarios.php">
                            <i class="fas fa-users me-1"></i>Usuarios
                        </a>
                    </li>
                </ul>
                
                <ul class="navbar-nav">
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user me-1"></i><?php echo htmlspecialchars($_SESSION['admin_nombre']); ?>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="perfil.php">
                                <i class="fas fa-user-edit me-1"></i>Mi Perfil
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">
                                <i class="fas fa-sign-out-alt me-1"></i>Cerrar Sesión
                            </a></li>
                        </ul>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container my-4">
        <div class="row">
            <div class="col-12">
                <h2 class="mb-4">
                    <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                </h2>
            </div>
        </div>

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['total']; ?></h4>
                                <p class="mb-0">Total PQRS</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clipboard-list fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-warning text-dark">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['pendientes']; ?></h4>
                                <p class="mb-0">Pendientes</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo $stats['mes_actual']; ?></h4>
                                <p class="mb-0">Este Mes</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-calendar fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h4 class="mb-0"><?php echo count($pqrs_recientes); ?></h4>
                                <p class="mb-0">Recientes</p>
                            </div>
                            <div class="align-self-center">
                                <i class="fas fa-star fa-2x"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <!-- PQRS Recientes -->
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-list me-2"></i>PQRS Recientes
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Radicado</th>
                                        <th>Tipo</th>
                                        <th>Solicitante</th>
                                        <th>Estado</th>
                                        <th>Fecha</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($pqrs_recientes as $pqrs): ?>
                                    <tr>
                                        <td>
                                            <strong><?php echo htmlspecialchars($pqrs['numero_radicado']); ?></strong>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">
                                                <?php echo getTipoText($pqrs['tipo']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo htmlspecialchars($pqrs['nombre_solicitante']); ?></td>
                                        <td>
                                            <span class="badge status-badge status-<?php echo $pqrs['estado']; ?>">
                                                <?php echo getEstadoText($pqrs['estado']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($pqrs['fecha_recepcion'])); ?></td>
                                        <td>
                                            <a href="ver_pqrs.php?id=<?php echo $pqrs['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="text-center mt-3">
                            <a href="pqrs.php" class="btn btn-primary">
                                <i class="fas fa-list me-1"></i>Ver Todas las PQRS
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Gráficos -->
            <div class="col-lg-4">
                <div class="card mb-3">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-pie me-2"></i>Por Estado
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php foreach ($stats['por_estado'] as $estado): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo getEstadoText($estado['estado']); ?></span>
                            <span class="badge bg-primary"><?php echo $estado['count']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
                
                <div class="card">
                    <div class="card-header">
                        <h6 class="mb-0">
                            <i class="fas fa-chart-bar me-2"></i>Por Tipo
                        </h6>
                    </div>
                    <div class="card-body">
                        <?php foreach ($stats['por_tipo'] as $tipo): ?>
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span><?php echo getTipoText($tipo['tipo']); ?></span>
                            <span class="badge bg-secondary"><?php echo $tipo['count']; ?></span>
                        </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 