-- =====================================================
-- Claudeats - Base de datos
-- MySQL 8.0.16 o superior
-- =====================================================

-- Uso:  mysql -u root -p < sql/init.sql   (o importar desde phpMyAdmin)
-- Las tablas usan IF NOT EXISTS: se puede ejecutar varias veces sin borrar datos.
-- =====================================================

CREATE DATABASE IF NOT EXISTS daw2mvc
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE daw2mvc;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 1;

-- =====================================================
-- USUARIOS
-- =====================================================

CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255),
    fecha_nacimiento DATE,
    rol VARCHAR(20) NOT NULL DEFAULT 'usuario'
        COMMENT 'Valores permitidos: usuario, admin',
    fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- CATEGORÍAS
-- =====================================================

CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    descripcion TEXT,
    activa BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- PRODUCTOS
-- =====================================================

CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10,2) NOT NULL,
    imagen VARCHAR(255),
    activo BOOLEAN NOT NULL DEFAULT TRUE,

    CONSTRAINT chk_productos_precio
        CHECK (precio >= 0),

    CONSTRAINT fk_productos_categoria
        FOREIGN KEY (categoria_id)
        REFERENCES categorias(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_productos_categoria (categoria_id),
    INDEX idx_productos_nombre (nombre),
    INDEX idx_productos_precio (precio)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- INGREDIENTES
-- =====================================================

CREATE TABLE IF NOT EXISTS ingredientes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    precio_extra DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    activo BOOLEAN NOT NULL DEFAULT TRUE,

    CONSTRAINT chk_ingredientes_precio
        CHECK (precio_extra >= 0)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- RELACIÓN PRODUCTOS - INGREDIENTES
-- =====================================================

CREATE TABLE IF NOT EXISTS producto_ingrediente (
    producto_id INT NOT NULL,
    ingrediente_id INT NOT NULL,
    cantidad DECIMAL(10,2) NOT NULL DEFAULT 1,

    PRIMARY KEY (producto_id, ingrediente_id),

    CONSTRAINT chk_producto_ingrediente_cantidad
        CHECK (cantidad > 0),

    CONSTRAINT fk_producto_ingrediente_producto
        FOREIGN KEY (producto_id)
        REFERENCES productos(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_producto_ingrediente_ingrediente
        FOREIGN KEY (ingrediente_id)
        REFERENCES ingredientes(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    INDEX idx_producto_ingrediente_ingrediente (ingrediente_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- OFERTAS
-- =====================================================

CREATE TABLE IF NOT EXISTS ofertas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    tipo VARCHAR(20) NOT NULL
        COMMENT 'Valores permitidos: descuento, 2x1, combo, codigo',
    valor DECIMAL(10,2),
    codigo VARCHAR(50) UNIQUE,
    fecha_inicio DATETIME NOT NULL,
    fecha_fin DATETIME,
    activa BOOLEAN NOT NULL DEFAULT TRUE,

    CONSTRAINT chk_ofertas_fechas
        CHECK (fecha_fin IS NULL OR fecha_fin >= fecha_inicio),

    CONSTRAINT chk_ofertas_valor
        CHECK (valor IS NULL OR valor >= 0)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- RELACIÓN OFERTAS - PRODUCTOS
-- =====================================================

CREATE TABLE IF NOT EXISTS oferta_producto (
    oferta_id INT NOT NULL,
    producto_id INT NOT NULL,

    PRIMARY KEY (oferta_id, producto_id),

    CONSTRAINT fk_oferta_producto_oferta
        FOREIGN KEY (oferta_id)
        REFERENCES ofertas(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_oferta_producto_producto
        FOREIGN KEY (producto_id)
        REFERENCES productos(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    INDEX idx_oferta_producto_producto (producto_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- PEDIDOS
-- =====================================================

CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'pendiente'
        COMMENT 'Valores: pendiente, confirmado, preparando, enviado, entregado, cancelado',
    fecha_pedido DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    subtotal DECIMAL(10,2) NOT NULL,
    descuento DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(10,2) NOT NULL,
    metodo_pago VARCHAR(50) NOT NULL DEFAULT 'simulado',
    estado_pago VARCHAR(20) NOT NULL DEFAULT 'pendiente'
        COMMENT 'Valores: pendiente, pagado, fallido',

    CONSTRAINT chk_pedidos_subtotal
        CHECK (subtotal >= 0),

    CONSTRAINT chk_pedidos_descuento
        CHECK (descuento >= 0),

    CONSTRAINT chk_pedidos_total
        CHECK (total >= 0),

    CONSTRAINT fk_pedidos_usuario
        FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_pedidos_usuario (usuario_id),
    INDEX idx_pedidos_fecha (fecha_pedido),
    INDEX idx_pedidos_estado (estado)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- DETALLES DEL PEDIDO
-- =====================================================

CREATE TABLE IF NOT EXISTS pedido_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NULL,
    nombre_producto VARCHAR(150) NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    cantidad INT NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,

    CONSTRAINT chk_pedido_detalle_cantidad
        CHECK (cantidad > 0),

    CONSTRAINT chk_pedido_detalle_precio
        CHECK (precio_unitario >= 0),

    CONSTRAINT chk_pedido_detalle_subtotal
        CHECK (subtotal >= 0),

    CONSTRAINT fk_pedido_detalle_pedido
        FOREIGN KEY (pedido_id)
        REFERENCES pedidos(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_pedido_detalle_producto
        FOREIGN KEY (producto_id)
        REFERENCES productos(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    INDEX idx_pedido_detalle_pedido (pedido_id),
    INDEX idx_pedido_detalle_producto (producto_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- INGREDIENTES PERSONALIZADOS DEL DETALLE DEL PEDIDO
-- =====================================================

CREATE TABLE IF NOT EXISTS pedido_detalle_ingrediente (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_detalle_id INT NOT NULL,
    ingrediente_id INT NULL,
    nombre_ingrediente VARCHAR(100) NOT NULL,
    precio_extra DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    accion VARCHAR(20) NOT NULL
        COMMENT 'Valores permitidos: incluido, quitado, añadido',

    CONSTRAINT chk_pedido_detalle_ingrediente_precio
        CHECK (precio_extra >= 0),

    CONSTRAINT fk_pedido_detalle_ingrediente_detalle
        FOREIGN KEY (pedido_detalle_id)
        REFERENCES pedido_detalle(id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,

    CONSTRAINT fk_pedido_detalle_ingrediente_ingrediente
        FOREIGN KEY (ingrediente_id)
        REFERENCES ingredientes(id)
        ON UPDATE CASCADE
        ON DELETE SET NULL,

    INDEX idx_pedido_detalle_ingrediente_detalle (pedido_detalle_id),
    INDEX idx_pedido_detalle_ingrediente_ingrediente (ingrediente_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4
  COLLATE=utf8mb4_unicode_ci;


-- =====================================================
-- DATOS DE EJEMPLO (INSERT IGNORE: no pisan datos existentes)
-- =====================================================

-- Los ids de categoría coinciden con los de homeController::carta()
INSERT IGNORE INTO categorias (id, nombre, descripcion) VALUES
    (4, 'Clásicos',     'Los bocadillos de siempre'),
    (6, 'Vegetarianos', 'Sin carne ni pescado'),
    (7, 'De temporada', 'Solo mientras duren los ingredientes'),
    (8, 'Combos',       'Bocadillo + bebida + complemento'),
    (9, 'Para grupos',  'Bandejas para compartir');

INSERT IGNORE INTO productos (id, categoria_id, nombre, descripcion, precio) VALUES
    (1, 4, 'Bocadillo de tortilla',    'Tortilla de patatas con tomate y aceite de oliva', 4.50),
    (2, 4, 'Bocadillo de jamón',       'Jamón serrano, tomate y aceite de oliva',          5.20),
    (3, 4, 'Bocadillo de lomo',        'Lomo a la plancha con queso y pimiento',           5.80),
    (4, 6, 'Bocadillo vegetal',        'Lechuga, tomate, huevo duro y espárragos',         4.90),
    (5, 6, 'Bocadillo de hummus',      'Hummus, verduras asadas y rúcula',                 5.40),
    (6, 7, 'Bocadillo de calçots',     'Calçots, romesco y queso fresco',                  6.50),
    (7, 8, 'Combo clásico',            'Bocadillo clásico + bebida + patatas',             7.90),
    (8, 9, 'Bandeja de 10 bocadillos', 'Surtido de mini bocadillos para compartir',       28.00);

INSERT IGNORE INTO ingredientes (id, nombre, precio_extra) VALUES
    (1, 'Tomate', 0.00), (2, 'Lechuga', 0.00), (3, 'Queso', 0.80), (4, 'Jamón', 1.20),
    (5, 'Huevo', 0.70), (6, 'Bacon', 1.00), (7, 'Pimiento', 0.50), (8, 'Cebolla', 0.30);

INSERT IGNORE INTO producto_ingrediente (producto_id, ingrediente_id) VALUES
    (1, 1), (1, 5), (2, 4), (2, 1), (3, 3), (3, 7), (4, 2), (4, 1), (4, 5), (5, 2), (5, 7);

-- Administrador de desarrollo: admin@claudeats.com / Admin1234 (cambiar en producción)
INSERT IGNORE INTO usuarios (nombre, email, password, telefono, direccion, fecha_nacimiento, rol) VALUES
    ('Administrador', 'admin@claudeats.com', '$2y$10$M2cRVKuOnY57DXebNrXOk.J4zTLKy55mTVH41J2KibpyNwpK2Pxam', '600000000', 'Calle Falsa 123, Barcelona', '1990-01-01', 'admin');

-- Ofertas de ejemplo. Tipos: descuento (valor = %), 2x1, combo (valor = precio del combo), codigo (valor = %)
INSERT IGNORE INTO ofertas (id, nombre, descripcion, tipo, valor, codigo, fecha_inicio, fecha_fin, activa) VALUES
    (1, 'Clásicos -20%',               '20% de descuento en todos los bocadillos clásicos',            'descuento', 20.00, NULL,          '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1),
    (2, '2x1 en el bocadillo vegetal', 'Llévate dos y paga uno: la unidad más barata de cada pareja es gratis', '2x1',   NULL,  NULL,          '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1),
    (3, 'Combo tortilla + vegetal',    'Tortilla y vegetal juntos por solo 8,00 €',                     'combo',      8.00, NULL,          '2026-01-01 00:00:00', '2027-12-31 23:59:59', 1),
    (4, 'Código BIENVENIDA10',         '10% de descuento en todo el pedido con el código BIENVENIDA10', 'codigo',    10.00, 'BIENVENIDA10', '2026-01-01 00:00:00', NULL,                  1),
    (5, 'Rebajas de verano',           '50% en el combo clásico (ya caducada)',                         'descuento', 50.00, NULL,          '2026-06-01 00:00:00', '2026-08-31 23:59:59', 1),
    (6, 'Especial San Valentín',       '15% en bocadillos de temporada (empieza en 2027)',              'descuento', 15.00, NULL,          '2027-02-01 00:00:00', '2027-02-28 23:59:59', 1);

INSERT IGNORE INTO oferta_producto (oferta_id, producto_id) VALUES
    (1, 1), (1, 2), (1, 3),
    (2, 4),
    (3, 1), (3, 4),
    (5, 7),
    (6, 6);