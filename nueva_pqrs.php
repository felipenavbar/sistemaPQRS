<?php
$page_title = "Nueva PQRS";
require_once 'config/database.php';

// Obtener categorías
$pdo = getConnection();
$stmt = $pdo->query("SELECT * FROM categorias WHERE activo = 1 ORDER BY nombre");
$categorias = $stmt->fetchAll();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validar datos
        $numero_radicado = $_POST['numero_radicado'];
        $tipo = $_POST['tipo'];
        $categoria_id = $_POST['categoria_id'] ?? null;
        $nombre_solicitante = trim($_POST['nombre_solicitante']);
        $email = trim($_POST['email']);
        $telefono = trim($_POST['telefono']);
        $documento_identidad = trim($_POST['documento_identidad']);
        $direccion = trim($_POST['direccion']);
        $asunto = trim($_POST['asunto']);
        $descripcion = trim($_POST['descripcion']);
        
        // Validaciones básicas
        if (empty($nombre_solicitante) || empty($email) || empty($asunto) || empty($descripcion)) {
            throw new Exception("Todos los campos obligatorios deben estar completos.");
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("El correo electrónico no es válido.");
        }
        
        // Procesar archivos adjuntos
        $archivos_adjuntos = '';
        if (!empty($_FILES['archivos']['name'][0])) {
            $upload_dir = 'uploads/';
            if (!is_dir($upload_dir)) {
                mkdir($upload_dir, 0755, true);
            }
            
            $archivos = [];
            foreach ($_FILES['archivos']['tmp_name'] as $key => $tmp_name) {
                if ($_FILES['archivos']['error'][$key] === UPLOAD_ERR_OK) {
                    $filename = uniqid() . '_' . $_FILES['archivos']['name'][$key];
                    $filepath = $upload_dir . $filename;
                    
                    if (move_uploaded_file($tmp_name, $filepath)) {
                        $archivos[] = $filename;
                    }
                }
            }
            $archivos_adjuntos = implode(',', $archivos);
        }
        
        // Insertar PQRS
        $stmt = $pdo->prepare("
            INSERT INTO pqrs (
                numero_radicado, tipo, categoria_id, nombre_solicitante, 
                email, telefono, documento_identidad, direccion, 
                asunto, descripcion, archivos_adjuntos
            ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
        
        $stmt->execute([
            $numero_radicado, $tipo, $categoria_id, $nombre_solicitante,
            $email, $telefono, $documento_identidad, $direccion,
            $asunto, $descripcion, $archivos_adjuntos
        ]);
        
        $mensaje = "success";
        $numero_radicado_guardado = $numero_radicado;
        
    } catch (Exception $e) {
        $error = $e->getMessage();
    }
}
?>
<?php include 'includes/header.php'; ?>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">
                    <i class="fas fa-plus me-2"></i>Nueva PQRS
                </h4>
            </div>
            <div class="card-body">
                <?php if (isset($mensaje) && $mensaje === 'success'): ?>
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>
                        <strong>¡PQRS creada exitosamente!</strong><br>
                        Su número de radicado es: <strong><?php echo $numero_radicado_guardado; ?></strong>
                        <button type="button" class="btn btn-sm btn-success ms-2" onclick="copiarRadicado('<?php echo $numero_radicado_guardado; ?>')">
                            <i class="fas fa-copy me-1"></i>Copiar
                        </button>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <?php if (isset($error)): ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Error:</strong> <?php echo $error; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="numero_radicado" class="form-label">Número de Radicado</label>
                                <input type="text" class="form-control" id="numero_radicado" name="numero_radicado" readonly>
                                <div class="form-text">Se genera automáticamente</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tipo" class="form-label required">Tipo de PQRS</label>
                                <select class="form-select" id="tipo" name="tipo" required>
                                    <option value="">Seleccione...</option>
                                    <option value="peticion">Petición</option>
                                    <option value="queja">Queja</option>
                                    <option value="reclamo">Reclamo</option>
                                    <option value="sugerencia">Sugerencia</option>
                                </select>
                                <div class="invalid-feedback">Por favor seleccione el tipo de PQRS.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row" id="categoria_div">
                        <div class="col-12">
                            <div class="mb-3">
                                <label for="categoria_id" class="form-label">Categoría</label>
                                <select class="form-select" id="categoria_id" name="categoria_id">
                                    <option value="">Seleccione una categoría...</option>
                                    <?php foreach ($categorias as $categoria): ?>
                                        <option value="<?php echo $categoria['id']; ?>">
                                            <?php echo htmlspecialchars($categoria['nombre']); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="nombre_solicitante" class="form-label required">Nombre Completo</label>
                                <input type="text" class="form-control" id="nombre_solicitante" name="nombre_solicitante" required>
                                <div class="invalid-feedback">Por favor ingrese su nombre completo.</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="email" class="form-label required">Correo Electrónico</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback">Por favor ingrese un correo electrónico válido.</div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="telefono" class="form-label">Teléfono</label>
                                <input type="tel" class="form-control" id="telefono" name="telefono">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="documento_identidad" class="form-label">Documento de Identidad</label>
                                <input type="text" class="form-control" id="documento_identidad" name="documento_identidad">
                            </div>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="direccion" class="form-label">Dirección</label>
                        <textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="asunto" class="form-label required">Asunto</label>
                        <input type="text" class="form-control" id="asunto" name="asunto" required>
                        <div class="invalid-feedback">Por favor ingrese el asunto de su PQRS.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="descripcion" class="form-label required">Descripción</label>
                        <textarea class="form-control" id="descripcion" name="descripcion" rows="5" required 
                                  placeholder="Describa detalladamente su petición, queja, reclamo o sugerencia..."></textarea>
                        <div class="invalid-feedback">Por favor ingrese la descripción de su PQRS.</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="archivos" class="form-label">Archivos Adjuntos</label>
                        <input type="file" class="form-control" id="archivos" name="archivos[]" multiple>
                        <div class="form-text">Formatos permitidos: PDF, DOC, DOCX, JPG, PNG, GIF. Máximo 5MB por archivo.</div>
                    </div>
                    
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="index.php" class="btn btn-secondary me-md-2">
                            <i class="fas fa-arrow-left me-1"></i>Cancelar
                        </a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-paper-plane me-1"></i>Enviar PQRS
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 