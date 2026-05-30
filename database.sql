-- Base de Datos para el Sistema de Inventario Multi-Sede
CREATE DATABASE IF NOT EXISTS inventory_system CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE inventory_system;

-- 1. ROLES Y PERMISOS
CREATE TABLE roles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL UNIQUE,
    descripcion TEXT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- 2. SEDES Y ÁREAS
CREATE TABLE sedes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    direccion VARCHAR(255),
    telefono VARCHAR(20),
    es_almacen_central BOOLEAN DEFAULT FALSE,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE areas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    sede_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    FOREIGN KEY (sede_id) REFERENCES sedes(id) ON DELETE CASCADE
);

-- 3. USUARIOS
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    rol_id INT NOT NULL,
    sede_id INT NULL,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    estado ENUM('activo', 'inactivo', 'bloqueado') DEFAULT 'activo',
    ultimo_acceso TIMESTAMP NULL,
    intentos_fallidos INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (rol_id) REFERENCES roles(id),
    FOREIGN KEY (sede_id) REFERENCES sedes(id)
);

-- 4. CATEGORÍAS Y UNIDADES
CREATE TABLE categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo'
);

CREATE TABLE unidades_medida (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    abreviatura VARCHAR(10) NOT NULL,
    tipo ENUM('peso', 'volumen', 'unidad', 'longitud') NOT NULL
);

-- 5. PRODUCTOS
CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) UNIQUE,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    categoria_id INT NOT NULL,
    unidad_id INT NOT NULL,
    precio_compra DECIMAL(10, 2) DEFAULT 0.00,
    precio_promedio DECIMAL(10, 2) DEFAULT 0.00,
    stock_minimo DECIMAL(10, 2) DEFAULT 0.00,
    stock_critico DECIMAL(10, 2) DEFAULT 0.00,
    stock_maximo DECIMAL(10, 2) DEFAULT 0.00,
    es_compuesto BOOLEAN DEFAULT FALSE,
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id),
    FOREIGN KEY (unidad_id) REFERENCES unidades_medida(id)
);

-- 6. STOCK POR SEDE
CREATE TABLE stock_sedes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    sede_id INT NOT NULL,
    stock_actual DECIMAL(10, 2) DEFAULT 0.00,
    stock_reservado DECIMAL(10, 2) DEFAULT 0.00,
    ultima_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY (producto_id, sede_id),
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE,
    FOREIGN KEY (sede_id) REFERENCES sedes(id) ON DELETE CASCADE
);

-- DATOS DE PRUEBA (MÍNIMOS PARA INICIAR)
INSERT INTO roles (nombre, descripcion) VALUES ('Super Admin', 'Control total'), ('Administrador', 'Gestión operativa'), ('Almacenero', 'Gestión de stock y pedidos'), ('Jefe Local', 'Responsable de sede');

INSERT INTO sedes (nombre, es_almacen_central) VALUES ('Almacén Central Principal', TRUE), ('Local Norte', FALSE), ('Local Sur', FALSE);

-- El password de 'admin@empresa.com' será 'Admin123'
INSERT INTO usuarios (rol_id, nombre, apellidos, email, password_hash) 
VALUES (1, 'Super', 'Admin', 'admin@empresa.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- 7. PEDIDOS (LOCALES -> ALMACÉN)
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo_pedido VARCHAR(50) UNIQUE NOT NULL,
    sede_origen_id INT NOT NULL,
    usuario_id INT NOT NULL,
    fecha_pedido TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_entrega_estimada DATE NULL,
    estado ENUM('pendiente', 'preparando', 'despachado', 'entregado', 'rechazado', 'cancelado') DEFAULT 'pendiente',
    prioridad ENUM('baja', 'normal', 'alta', 'urgente') DEFAULT 'normal',
    observaciones TEXT,
    FOREIGN KEY (sede_origen_id) REFERENCES sedes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

CREATE TABLE pedidos_detalles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad_solicitada DECIMAL(10, 2) NOT NULL,
    cantidad_entregada DECIMAL(10, 2) DEFAULT 0.00,
    estado_item ENUM('pendiente', 'completo', 'parcial', 'sin_stock') DEFAULT 'pendiente',
    observacion_item TEXT,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- 8. PRODUCTOS COMPUESTOS / RECETAS
CREATE TABLE recetas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_compuesto_id INT NOT NULL,
    rendimiento DECIMAL(10,2) DEFAULT 1.00,
    instrucciones TEXT,
    FOREIGN KEY (producto_compuesto_id) REFERENCES productos(id) ON DELETE CASCADE
);

CREATE TABLE recetas_ingredientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receta_id INT NOT NULL,
    producto_insumo_id INT NOT NULL,
    cantidad DECIMAL(10,4) NOT NULL,
    FOREIGN KEY (receta_id) REFERENCES recetas(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_insumo_id) REFERENCES productos(id)
);

-- 9. COMPRAS Y PROVEEDORES
CREATE TABLE proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_empresa VARCHAR(150) NOT NULL,
    ruc_dni VARCHAR(20) UNIQUE,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo'
);

CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    proveedor_id INT NOT NULL,
    numero_factura VARCHAR(100),
    fecha_compra DATE,
    total DECIMAL(10,2) DEFAULT 0.00,
    estado ENUM('completada', 'anulada') DEFAULT 'completada',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id)
);

CREATE TABLE compras_detalles (
    id INT AUTO_INCREMENT PRIMARY KEY,
    compra_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (compra_id) REFERENCES compras(id) ON DELETE CASCADE,
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- 10. KARDEX / MOVIMIENTOS DE INVENTARIO (AUDITORÍA)
CREATE TABLE movimientos_inventario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    sede_id INT NOT NULL,
    usuario_id INT NOT NULL,
    tipo_movimiento ENUM('ingreso_compra', 'ingreso_traslado', 'salida_traslado', 'salida_consumo', 'ajuste_positivo', 'ajuste_negativo', 'merma', 'produccion') NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL,
    stock_anterior DECIMAL(10,2) NOT NULL,
    stock_nuevo DECIMAL(10,2) NOT NULL,
    referencia_id INT NULL,
    motivo VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (producto_id) REFERENCES productos(id),
    FOREIGN KEY (sede_id) REFERENCES sedes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- 11. PRODUCCIÓN (FABRICACIÓN DE RECETAS)
CREATE TABLE producciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    receta_id INT NOT NULL,
    sede_id INT NOT NULL,
    usuario_id INT NOT NULL,
    cantidad_producida DECIMAL(10,2) NOT NULL,
    fecha_produccion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (receta_id) REFERENCES recetas(id),
    FOREIGN KEY (sede_id) REFERENCES sedes(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- 12. CONFIGURACIÓN GENERAL
CREATE TABLE configuracion (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_empresa VARCHAR(150) NOT NULL,
    ruc_dni VARCHAR(20),
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    moneda VARCHAR(5) DEFAULT 'USD',
    impuesto DECIMAL(5,2) DEFAULT 18.00
);

INSERT INTO configuracion (nombre_empresa, ruc_dni, moneda) VALUES ('Mi Empresa SAC', '20123456789', 'USD');
