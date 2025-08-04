<?php
session_start();
require_once '../config/database.php';

// Verificar si está logueado
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

$pdo = getConnection();

// Filtros
$filtro_estado = $_GET['estado'] ?? '';
$filtro_tipo = $_GET['tipo'] ?? '';
$filtro_fecha = $_GET['fecha'] ?? '';
$busqueda = $_GET['busqueda'] ?? '';

// Construir consulta
$where_conditions = [];
$params = [];

if ($filtro_estado) {
    $where_conditions[] = "p.estado = ?";
    $params[] = $filtro_estado;
}

if ($filtro_tipo) {
    $where_conditions[] = "p.tipo = ?";
    $params[] = $filtro_tipo;
}

if ($filtro_fecha) {
    $where_conditions[] = "DATE(p.fecha_recepcion) = ?";
    $params[] = $filtro_fecha;
}

if ($busqueda) {
    $where_conditions[] = "(p.numero_radicado LIKE ? OR p.nombre_solicitante LIKE ? OR p.asunto LIKE ?)";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
    $params[] = "%$busqueda%";
}

$where_clause = '';
if (!empty($where_conditions)) {
    $where_clause = 'WHERE ' . implode(' AND ', $where_conditions);
}

// Paginación
$por_pagina = 20;
$pagina = $_GET['pagina'] ?? 1;
$offset = ($pagina - 1) * $por_pagina;

// Contar total de registros
$count_sql = "SELECT COUNT(*) as total FROM pqrs p LEFT JOIN categorias c ON p.categoria_id = c.id $where_clause";
$stmt = $pdo->prepare($count_sql);
$stmt->execute($params);
$total_registros = $stmt->fetch()['total'];
$total_paginas = ceil($total_registros / $por_pagina);

// Obtener PQRS
$sql = "SELECT p.*, c.nombre as categoria_nombre, u.nombre as usuario_asignado_nombre 
        FROM pqrs p 
        LEFT JOIN categorias c ON p.categoria_id = c.id 
        LEFT JOIN usuarios u ON p.usuario_asignado = u.id 
        $where_clause 
        ORDER BY p.fecha_recepcion DESC 
        LIMIT $por_pagina OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$pqrs_list = $stmt->fetchAll();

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
    <title>Gestionar PQRS - Sistema PQRS</title>
    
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
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-home me-1"></i>Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="pqrs.php">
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2>
                        <i class="fas fa-clipboard-list me-2"></i>Gestionar PQRS
                    </h2>
                    <span class="badge bg-primary fs-6"><?php echo $total_registros; ?> registros</span>
                </div>
            </div>
        </div>

        <!-- Filtros -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">
                    <i class="fas fa-filter me-2"></i>Filtros
                </h5>
            </div>
            <div class="card-body">
                <form method="GET" class="row g-3">
                    <div class="col-md-3">
                        <label for="busqueda" class="form-label">Buscar</label>
                        <input type="text" class="form-control" id="busqueda" name="busqueda" 
                               value="<?php echo htmlspecialchars($busqueda); ?>" 
                               placeholder="Radicado, solicitante, asunto...">
                    </div>
                    
                    <div class="col-md-2">
                        <label for="estado" class="form-label">Estado</label>
                        <select class="form-select" id="estado" name="estado">
                            <option value="">Todos</option>
                            <option value="recibido" <?php echo $filtro_estado === 'recibido' ? 'selected' : ''; ?>>Recibido</option>
                            <option value="en_revision" <?php echo $filtro_estado === 'en_revision' ? 'selected' : ''; ?>>En Revisión</option>
                            <option value="en_proceso" <?php echo $filtro_estado === 'en_proceso' ? 'selected' : ''; ?>>En Proceso</option>
                            <option value="resuelto" <?php echo $filtro_estado === 'resuelto' ? 'selected' : ''; ?>>Resuelto</option>
                            <option value="cerrado" <?php echo $filtro_estado === 'cerrado' ? 'selected' : ''; ?>>Cerrado</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="tipo" class="form-label">Tipo</label>
                        <select class="form-select" id="tipo" name="tipo">
                            <option value="">Todos</option>
                            <option value="peticion" <?php echo $filtro_tipo === 'peticion' ? 'selected' : ''; ?>>Petición</option>
                            <option value="queja" <?php echo $filtro_tipo === 'queja' ? 'selected' : ''; ?>>Queja</option>
                            <option value="reclamo" <?php echo $filtro_tipo === 'reclamo' ? 'selected' : ''; ?>>Reclamo</option>
                            <option value="sugerencia" <?php echo $filtro_tipo === 'sugerencia' ? 'selected' : ''; ?>>Sugerencia</option>
                        </select>
                    </div>
                    
                    <div class="col-md-2">
                        <label for="fecha" class="form-label">Fecha</label>
                        <input type="date" class="form-control" id="fecha" name="fecha" 
                               value="<?php echo htmlspecialchars($filtro_fecha); ?>">
                    </div>
                    
                    <div class="col-md-3 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary me-2">
                            <i class="fas fa-search me-1"></i>Filtrar
                        </button>
                        <a href="pqrs.php" class="btn btn-secondary">
                            <i class="fas fa-times me-1"></i>Limpiar
                        </a>
                    </div>
                </form>
            </div>
        </div>

        <!-- Tabla de PQRS -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Radicado</th>
                                <th>Tipo</th>
                                <th>Solicitante</th>
                                <th>Asunto</th>
                                <th>Estado</th>
                                <th>Prioridad</th>
                                <th>Fecha</th>
                                <th>Asignado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($pqrs_list as $pqrs): ?>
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
                                    <span class="text-truncate d-inline-block" style="max-width: 200px;" 
                                          title="<?php echo htmlspecialchars($pqrs['asunto']); ?>">
                                        <?php echo htmlspecialchars($pqrs['asunto']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge status-badge status-<?php echo $pqrs['estado']; ?>">
                                        <?php echo getEstadoText($pqrs['estado']); ?>
                                    </span>
                                </td>
                                <td>
                                    <span class="badge priority-badge priority-<?php echo $pqrs['prioridad']; ?>">
                                        <?php echo ucfirst($pqrs['prioridad']); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d/m/Y', strtotime($pqrs['fecha_recepcion'])); ?></td>
                                <td>
                                    <?php if ($pqrs['usuario_asignado_nombre']): ?>
                                        <span class="badge bg-info"><?php echo htmlspecialchars($pqrs['usuario_asignado_nombre']); ?></span>
                                    <?php else: ?>
                                        <span class="badge bg-light text-dark">Sin asignar</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="btn-group" role="group">
                                        <a href="ver_pqrs.php?id=<?php echo $pqrs['id']; ?>" 
                                           class="btn btn-sm btn-outline-primary" title="Ver detalles">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="editar_pqrs.php?id=<?php echo $pqrs['id']; ?>" 
                                           class="btn btn-sm btn-outline-warning" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-sm btn-outline-danger" 
                                                onclick="confirmarEliminacion('¿Está seguro de eliminar esta PQRS?')" 
                                                title="Eliminar">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Paginación -->
                <?php if ($total_paginas > 1): ?>
                <nav aria-label="Navegación de páginas">
                    <ul class="pagination justify-content-center">
                        <?php if ($pagina > 1): ?>
                            <li class="page-item">
                                <a class="page-link" href="?pagina=<?php echo $pagina - 1; ?>&estado=<?php echo $filtro_estado; ?>&tipo=<?php echo $filtro_tipo; ?>&fecha=<?php echo $filtro_fecha; ?>&busqueda=<?php echo urlencode($busqueda); ?>">
                                    Anterior
                                </a>
                            </li>
                        <?php endif; ?>
                        
                        <?php for ($i = max(1, $pagina - 2); $i <= min($total_paginas, $pagina + 2); $i++): ?>
                            <li class="page-item <?php echo $i == $pagina ? 'active' : ''; ?>">
                                <a class="page-link" href="?pagina=<?php echo $i; ?>&estado=<?php echo $filtro_estado; ?>&tipo=<?php echo $filtro_tipo; ?>&fecha=<?php echo $filtro_fecha; ?>&busqueda=<?php echo urlencode($busqueda); ?>">
                                    <?php echo $i; ?>
                                </a>
                            </li>
                        <?php endfor; ?>
                        
                        <?php if ($pagina < $total_paginas): ?>
                            <li class="page-item">
                                <a class="page-link" href="?pagina=<?php echo $pagina + 1; ?>&estado=<?php echo $filtro_estado; ?>&tipo=<?php echo $filtro_tipo; ?>&fecha=<?php echo $filtro_fecha; ?>&busqueda=<?php echo urlencode($busqueda); ?>">
                                    Siguiente
                                </a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </nav>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../assets/js/script.js"></script>
</body>
</html> 