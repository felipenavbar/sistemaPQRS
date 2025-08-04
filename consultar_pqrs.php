<?php
$page_title = "Consultar PQRS";
require_once 'config/database.php';

$pqrs = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $numero_radicado = trim($_POST['numero_radicado']);
    $email = trim($_POST['email']);
    
    if (!empty($numero_radicado) && !empty($email)) {
        try {
            $pdo = getConnection();
            $stmt = $pdo->prepare("
                SELECT p.*, c.nombre as categoria_nombre 
                FROM pqrs p 
                LEFT JOIN categorias c ON p.categoria_id = c.id 
                WHERE p.numero_radicado = ? AND p.email = ?
            ");
            $stmt->execute([$numero_radicado, $email]);
            $pqrs = $stmt->fetch();
            
            if (!$pqrs) {
                $error = "No se encontró una PQRS con el número de radicado y correo electrónico proporcionados.";
            }
        } catch (Exception $e) {
            $error = "Error al consultar la PQRS: " . $e->getMessage();
        }
    } else {
        $error = "Por favor complete todos los campos.";
    }
}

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
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-search me-2"></i>Consultar Estado de PQRS
                </h4>
            </div>
            <div class="card-body">
                <?php if (!$pqrs): ?>
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="numero_radicado" class="form-label required">Número de Radicado</label>
                                    <input type="text" class="form-control" id="numero_radicado" name="numero_radicado" 
                                           placeholder="Ej: PQRS-20241201-143022" required>
                                    <div class="invalid-feedback">Por favor ingrese el número de radicado.</div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label required">Correo Electrónico</label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="Correo con el que registró la PQRS" required>
                                    <div class="invalid-feedback">Por favor ingrese su correo electrónico.</div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search me-1"></i>Consultar
                            </button>
                        </div>
                    </form>
                    
                    <?php if ($error): ?>
                        <div class="alert alert-danger alert-dismissible fade show mt-3" role="alert">
                            <i class="fas fa-exclamation-triangle me-2"></i>
                            <?php echo $error; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                <?php else: ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>PQRS encontrada</strong>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Información General</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Número de Radicado:</strong></td>
                                    <td>
                                        <?php echo htmlspecialchars($pqrs['numero_radicado']); ?>
                                        <button type="button" class="btn btn-sm btn-outline-primary ms-2" 
                                                onclick="copiarRadicado('<?php echo $pqrs['numero_radicado']; ?>')">
                                            <i class="fas fa-copy"></i>
                                        </button>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Tipo:</strong></td>
                                    <td><?php echo getTipoText($pqrs['tipo']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Categoría:</strong></td>
                                    <td><?php echo htmlspecialchars($pqrs['categoria_nombre'] ?? 'No especificada'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Estado:</strong></td>
                                    <td>
                                        <span class="badge status-badge status-<?php echo $pqrs['estado']; ?>">
                                            <?php echo getEstadoText($pqrs['estado']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Prioridad:</strong></td>
                                    <td>
                                        <span class="badge priority-badge priority-<?php echo $pqrs['prioridad']; ?>">
                                            <?php echo ucfirst($pqrs['prioridad']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Fecha de Recepción:</strong></td>
                                    <td><?php echo date('d/m/Y H:i', strtotime($pqrs['fecha_recepcion'])); ?></td>
                                </tr>
                                <?php if ($pqrs['fecha_limite']): ?>
                                <tr>
                                    <td><strong>Fecha Límite:</strong></td>
                                    <td><?php echo date('d/m/Y', strtotime($pqrs['fecha_limite'])); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Datos del Solicitante</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>Nombre:</strong></td>
                                    <td><?php echo htmlspecialchars($pqrs['nombre_solicitante']); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?php echo htmlspecialchars($pqrs['email']); ?></td>
                                </tr>
                                <?php if ($pqrs['telefono']): ?>
                                <tr>
                                    <td><strong>Teléfono:</strong></td>
                                    <td><?php echo htmlspecialchars($pqrs['telefono']); ?></td>
                                </tr>
                                <?php endif; ?>
                                <?php if ($pqrs['documento_identidad']): ?>
                                <tr>
                                    <td><strong>Documento:</strong></td>
                                    <td><?php echo htmlspecialchars($pqrs['documento_identidad']); ?></td>
                                </tr>
                                <?php endif; ?>
                            </table>
                        </div>
                    </div>
                    
                    <div class="row mt-4">
                        <div class="col-12">
                            <h5>Detalles de la PQRS</h5>
                            <div class="card">
                                <div class="card-body">
                                    <h6>Asunto:</h6>
                                    <p class="mb-3"><?php echo htmlspecialchars($pqrs['asunto']); ?></p>
                                    
                                    <h6>Descripción:</h6>
                                    <p><?php echo nl2br(htmlspecialchars($pqrs['descripcion'])); ?></p>
                                    
                                    <?php if ($pqrs['respuesta']): ?>
                                        <hr>
                                        <h6 class="text-success">Respuesta:</h6>
                                        <p class="text-success"><?php echo nl2br(htmlspecialchars($pqrs['respuesta'])); ?></p>
                                        <?php if ($pqrs['fecha_resolucion']): ?>
                                            <small class="text-muted">
                                                Respondido el: <?php echo date('d/m/Y H:i', strtotime($pqrs['fecha_resolucion'])); ?>
                                            </small>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <?php if ($pqrs['archivos_adjuntos']): ?>
                    <div class="row mt-3">
                        <div class="col-12">
                            <h6>Archivos Adjuntos:</h6>
                            <ul class="list-unstyled">
                                <?php foreach (explode(',', $pqrs['archivos_adjuntos']) as $archivo): ?>
                                    <li>
                                        <i class="fas fa-paperclip me-2"></i>
                                        <a href="uploads/<?php echo htmlspecialchars($archivo); ?>" target="_blank">
                                            <?php echo htmlspecialchars($archivo); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                        <a href="consultar_pqrs.php" class="btn btn-secondary">
                            <i class="fas fa-search me-1"></i>Nueva Consulta
                        </a>
                        <a href="index.php" class="btn btn-primary">
                            <i class="fas fa-home me-1"></i>Inicio
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 