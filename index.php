<?php
$page_title = "Inicio";
require_once 'config/database.php';
?>
<?php include 'includes/header.php'; ?>

<div class="hero-section text-center">
    <div class="container">
        <h1 class="display-4 mb-4">
            <i class="fas fa-clipboard-list me-3"></i>
            Sistema PQRS
        </h1>
        <p class="lead mb-4">
            Sistema de Peticiones, Quejas, Reclamos y Sugerencias
        </p>
        <div class="row justify-content-center">
            <div class="col-md-6">
                <a href="nueva_pqrs.php" class="btn btn-light btn-lg me-3">
                    <i class="fas fa-plus me-2"></i>Nueva PQRS
                </a>
                <a href="consultar_pqrs.php" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-search me-2"></i>Consultar
                </a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-4">
        <div class="feature-card">
            <i class="fas fa-file-alt"></i>
            <h4>Peticiones</h4>
            <p>Realice solicitudes de información, documentos o servicios que requiera de la entidad.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card">
            <i class="fas fa-exclamation-triangle"></i>
            <h4>Quejas</h4>
            <p>Manifieste su inconformidad por la prestación de un servicio o la conducta de un funcionario.</p>
        </div>
    </div>
    <div class="col-md-4">
        <div class="feature-card">
            <i class="fas fa-hand-paper"></i>
            <h4>Reclamos</h4>
            <p>Exprese su desacuerdo con una decisión o actuación de la entidad.</p>
        </div>
    </div>
</div>

<div class="row mt-4">
    <div class="col-md-6">
        <div class="feature-card">
            <i class="fas fa-lightbulb"></i>
            <h4>Sugerencias</h4>
            <p>Proponga ideas para mejorar los servicios o procesos de la entidad.</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="feature-card">
            <i class="fas fa-chart-line"></i>
            <h4>Seguimiento</h4>
            <p>Consulte el estado de sus PQRS y reciba respuestas oportunas.</p>
        </div>
    </div>
</div>

<div class="row mt-5">
    <div class="col-12">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    Información Importante
                </h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-clock me-2"></i>Tiempos de Respuesta</h6>
                        <ul class="list-unstyled">
                            <li><strong>Peticiones:</strong> 15 días hábiles</li>
                            <li><strong>Quejas:</strong> 15 días hábiles</li>
                            <li><strong>Reclamos:</strong> 30 días hábiles</li>
                            <li><strong>Sugerencias:</strong> 15 días hábiles</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-shield-alt me-2"></i>Datos Requeridos</h6>
                        <ul class="list-unstyled">
                            <li>Nombre completo del solicitante</li>
                            <li>Documento de identidad</li>
                            <li>Dirección de correspondencia</li>
                            <li>Teléfono y correo electrónico</li>
                            <li>Descripción clara y detallada</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?> 