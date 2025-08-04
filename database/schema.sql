-- Crear base de datos
CREATE DATABASE IF NOT EXISTS sistema_pqrs CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE sistema_pqrs;

-- Tabla de usuarios (administradores)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'operador') DEFAULT 'operador',
    activo BOOLEAN DEFAULT TRUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tabla de categorías de PQRS
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    activo BOOLEAN DEFAULT TRUE
);

-- Tabla principal de PQRS
CREATE TABLE pqrs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    numero_radicado VARCHAR(20) UNIQUE NOT NULL,
    tipo ENUM('peticion', 'queja', 'reclamo', 'sugerencia') NOT NULL,
    categoria_id INT,
    nombre_solicitante VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    telefono VARCHAR(20),
    documento_identidad VARCHAR(20),
    direccion TEXT,
    asunto VARCHAR(200) NOT NULL,
    descripcion TEXT NOT NULL,
    estado ENUM('recibido', 'en_revision', 'en_proceso', 'resuelto', 'cerrado') DEFAULT 'recibido',
    prioridad ENUM('baja', 'media', 'alta', 'urgente') DEFAULT 'media',
    fecha_recepcion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_limite DATE,
    fecha_resolucion TIMESTAMP NULL,
    usuario_asignado INT NULL,
    respuesta TEXT,
    archivos_adjuntos TEXT,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (usuario_asignado) REFERENCES usuarios(id)
);

-- Tabla de seguimiento de PQRS
CREATE TABLE seguimiento_pqrs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pqrs_id INT NOT NULL,
    usuario_id INT NOT NULL,
    accion VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pqrs_id) REFERENCES pqrs(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- Insertar datos iniciales
INSERT INTO categorias (nombre, descripcion) VALUES
('Servicios Públicos', 'Problemas con servicios de agua, electricidad, gas, etc.'),
('Infraestructura', 'Problemas con calles, puentes, parques, alumbrado público'),
('Seguridad', 'Denuncias sobre seguridad ciudadana'),
('Salud', 'Problemas relacionados con servicios de salud'),
('Educación', 'Problemas relacionados con instituciones educativas'),
('Transporte', 'Problemas con transporte público'),
('Medio Ambiente', 'Problemas ambientales y contaminación'),
('Otros', 'Otras categorías no especificadas');

-- Insertar usuario administrador por defecto
INSERT INTO usuarios (nombre, email, password, rol) VALUES
('Administrador', 'admin@sistema.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin');
-- Password: password 