# Sistema PQRS - Peticiones, Quejas, Reclamos y Sugerencias

Un sistema completo para la gestión de PQRS desarrollado en PHP y MySQL, con interfaz moderna y funcionalidades administrativas.

## Características

### Para Ciudadanos
- ✅ Crear nuevas PQRS con formulario intuitivo
- ✅ Consultar estado de PQRS por número de radicado
- ✅ Subir archivos adjuntos (PDF, DOC, imágenes)
- ✅ Interfaz responsive y moderna
- ✅ Validación de formularios en tiempo real

### Para Administradores
- ✅ Panel administrativo completo
- ✅ Dashboard con estadísticas
- ✅ Gestión de PQRS (ver, editar, responder)
- ✅ Filtros avanzados y búsqueda
- ✅ Gestión de categorías
- ✅ Gestión de usuarios
- ✅ Sistema de seguimiento

## Requisitos del Sistema

- PHP 7.4 o superior
- MySQL 5.7 o superior
- Servidor web (Apache/Nginx)
- Extensiones PHP: PDO, PDO_MySQL, fileinfo

## Instalación

### 1. Configurar Base de Datos

1. Crear una base de datos MySQL llamada `sistema_pqrs`
2. Importar el archivo `database/schema.sql` en tu base de datos
3. Verificar que las tablas se crearon correctamente

### 2. Configurar Conexión

Editar el archivo `config/database.php` con tus credenciales:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'tu_usuario');
define('DB_PASS', 'tu_password');
define('DB_NAME', 'sistema_pqrs');
```

### 3. Configurar Servidor Web

1. Copiar todos los archivos a tu directorio web
2. Asegurar que el directorio `uploads/` tenga permisos de escritura (755)
3. Configurar el servidor web para servir desde la raíz del proyecto

### 4. Credenciales por Defecto

**Administrador:**
- Email: `admin@sistema.com`
- Contraseña: `password`

## Estructura del Proyecto

```
sistemaPQRS/
├── admin/                 # Panel administrativo
│   ├── dashboard.php     # Dashboard principal
│   ├── login.php         # Login de administradores
│   ├── logout.php        # Cerrar sesión
│   ├── pqrs.php          # Gestión de PQRS
│   └── ...
├── assets/               # Recursos estáticos
│   ├── css/
│   │   └── style.css    # Estilos personalizados
│   └── js/
│       └── script.js    # JavaScript
├── config/
│   └── database.php     # Configuración de BD
├── database/
│   └── schema.sql       # Esquema de la BD
├── includes/
│   ├── header.php       # Header común
│   └── footer.php       # Footer común
├── uploads/             # Archivos subidos
├── index.php            # Página principal
├── nueva_pqrs.php       # Crear PQRS
├── consultar_pqrs.php   # Consultar PQRS
└── README.md
```

## Uso del Sistema

### Para Ciudadanos

1. **Crear PQRS:**
   - Ir a "Nueva PQRS"
   - Completar el formulario
   - Adjuntar archivos si es necesario
   - Enviar y guardar el número de radicado

2. **Consultar PQRS:**
   - Ir a "Consultar"
   - Ingresar número de radicado y email
   - Ver estado y respuesta

### Para Administradores

1. **Acceder al Panel:**
   - Ir a "Administración"
   - Usar credenciales de administrador

2. **Gestionar PQRS:**
   - Ver todas las PQRS en el dashboard
   - Filtrar por estado, tipo, fecha
   - Editar y responder PQRS
   - Asignar a usuarios

## Funcionalidades Técnicas

### Seguridad
- ✅ Validación de formularios
- ✅ Sanitización de datos
- ✅ Protección contra SQL Injection
- ✅ Contraseñas hasheadas
- ✅ Control de sesiones

### Base de Datos
- ✅ Estructura normalizada
- ✅ Relaciones entre tablas
- ✅ Índices para optimización
- ✅ Datos de prueba incluidos

### Interfaz
- ✅ Bootstrap 5
- ✅ Font Awesome icons
- ✅ Responsive design
- ✅ Validación JavaScript
- ✅ Notificaciones toast

## Personalización

### Cambiar Colores
Editar `assets/css/style.css`:
```css
:root {
    --primary-color: #007bff;
    --secondary-color: #6c757d;
}
```

### Agregar Categorías
Insertar en la tabla `categorias`:
```sql
INSERT INTO categorias (nombre, descripcion) 
VALUES ('Nueva Categoría', 'Descripción de la categoría');
```

### Modificar Estados
Editar las funciones en los archivos PHP:
```php
function getEstadoText($estado) {
    $estados = [
        'recibido' => 'Recibido',
        // Agregar nuevos estados aquí
    ];
    return $estados[$estado] ?? $estado;
}
```

## Mantenimiento

### Respaldos
- Respaldar la base de datos regularmente
- Respaldar archivos en `uploads/`
- Mantener copias de seguridad del código

### Logs
- Revisar logs del servidor web
- Monitorear errores de PHP
- Verificar acceso a archivos

## Soporte

Para reportar problemas o solicitar mejoras:
1. Revisar la documentación
2. Verificar configuración del servidor
3. Consultar logs de errores
4. Contactar al administrador del sistema

## Licencia

Este proyecto es de uso libre para fines educativos y comerciales.

---

**Desarrollado con ❤️ usando PHP, MySQL y Bootstrap** 