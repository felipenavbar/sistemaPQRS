// Funciones JavaScript para el Sistema PQRS

document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });

    // Validación de formularios
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });

    // Función para generar número de radicado
    function generarNumeroRadicado() {
        const fecha = new Date();
        const año = fecha.getFullYear();
        const mes = String(fecha.getMonth() + 1).padStart(2, '0');
        const dia = String(fecha.getDate()).padStart(2, '0');
        const hora = String(fecha.getHours()).padStart(2, '0');
        const minuto = String(fecha.getMinutes()).padStart(2, '0');
        const segundo = String(fecha.getSeconds()).padStart(2, '0');
        
        return `PQRS-${año}${mes}${dia}-${hora}${minuto}${segundo}`;
    }

    // Asignar número de radicado automáticamente
    const numeroRadicadoInput = document.getElementById('numero_radicado');
    if (numeroRadicadoInput && !numeroRadicadoInput.value) {
        numeroRadicadoInput.value = generarNumeroRadicado();
    }

    // Función para mostrar/ocultar campos según el tipo de PQRS
    const tipoPQRS = document.getElementById('tipo');
    const categoriaDiv = document.getElementById('categoria_div');
    
    if (tipoPQRS && categoriaDiv) {
        tipoPQRS.addEventListener('change', function() {
            if (this.value === 'sugerencia') {
                categoriaDiv.style.display = 'none';
            } else {
                categoriaDiv.style.display = 'block';
            }
        });
    }

    // Función para validar archivos adjuntos
    const fileInput = document.getElementById('archivos');
    if (fileInput) {
        fileInput.addEventListener('change', function() {
            const files = this.files;
            const maxSize = 5 * 1024 * 1024; // 5MB
            const allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            
            for (let i = 0; i < files.length; i++) {
                const file = files[i];
                
                if (file.size > maxSize) {
                    alert(`El archivo ${file.name} es demasiado grande. El tamaño máximo es 5MB.`);
                    this.value = '';
                    return;
                }
                
                if (!allowedTypes.includes(file.type)) {
                    alert(`El archivo ${file.name} no es un tipo de archivo permitido.`);
                    this.value = '';
                    return;
                }
            }
        });
    }

    // Función para copiar número de radicado al portapapeles
    function copiarRadicado(numero) {
        navigator.clipboard.writeText(numero).then(function() {
            // Mostrar notificación de éxito
            const toast = document.createElement('div');
            toast.className = 'toast align-items-center text-white bg-success border-0 position-fixed';
            toast.style.top = '20px';
            toast.style.right = '20px';
            toast.style.zIndex = '9999';
            toast.innerHTML = `
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fas fa-check me-2"></i>Número de radicado copiado al portapapeles
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            `;
            document.body.appendChild(toast);
            const bsToast = new bootstrap.Toast(toast);
            bsToast.show();
            
            // Remover el toast después de que se oculte
            toast.addEventListener('hidden.bs.toast', function() {
                document.body.removeChild(toast);
            });
        });
    }

    // Hacer la función copiarRadicado disponible globalmente
    window.copiarRadicado = copiarRadicado;

    // Función para confirmar eliminación
    function confirmarEliminacion(mensaje = '¿Está seguro de que desea eliminar este elemento?') {
        return confirm(mensaje);
    }

    // Hacer la función confirmarEliminacion disponible globalmente
    window.confirmarEliminacion = confirmarEliminacion;
}); 