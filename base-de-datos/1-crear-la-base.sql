-- Bretes y Cepos Paraguay: estructura y catálogo inicial.
-- Es para instalaciones nuevas. Volver a importarlo no borra nada, pero repone
-- los productos iniciales que hayas eliminado o renombrado desde el panel.
-- En un hosting donde la base ya existe, quitá las líneas CREATE DATABASE y USE.
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS bretes_cepos DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bretes_cepos;

-- Cuentas del sitio (login, registro y Google)
CREATE TABLE IF NOT EXISTS usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    telefono VARCHAR(50) NULL COMMENT 'Lo completa el cliente; se usa para llenar la compra',
    ciudad VARCHAR(100) NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL COMMENT 'Cifrada. Vacía: solo entra con Google',
    rol ENUM('cliente', 'editor', 'admin') NOT NULL DEFAULT 'cliente',
    cambiar_clave BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Tiene una contraseña temporal: debe elegir la suya al entrar',
    google_id VARCHAR(255) CHARACTER SET ascii COLLATE ascii_bin NULL UNIQUE COMMENT 'Cuenta de Google con la que entra. NULL: solo con contraseña',
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Intentos fallidos de inicio de sesión, para frenar ataques
CREATE TABLE IF NOT EXISTS login_intentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ip VARCHAR(45) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_login_intentos (ip, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Formularios enviados desde cada conexión, para frenar los envíos en masa
CREATE TABLE IF NOT EXISTS envios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(20) NOT NULL,
    ip VARCHAR(45) NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_envios (tipo, ip, fecha)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Códigos para recuperar la contraseña por correo. Uno por cuenta
CREATE TABLE IF NOT EXISTS codigos_clave (
    usuario_id INT PRIMARY KEY,
    codigo VARCHAR(255) NOT NULL COMMENT 'Cifrado. Vacío: ya se usó o la cuenta entra solo con Google',
    vence DATETIME NOT NULL,
    intentos TINYINT NOT NULL DEFAULT 0,
    CONSTRAINT fk_codigos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Rubros del catálogo (Cepos, Básculas...)
CREATE TABLE IF NOT EXISTS categorias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    etiqueta VARCHAR(50) NOT NULL,
    icono VARCHAR(50) NOT NULL,
    descripcion VARCHAR(500) NOT NULL,
    consulta VARCHAR(150) NOT NULL COMMENT 'Texto inicial del mensaje de WhatsApp',
    orden INT NOT NULL DEFAULT 0,
    activo BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Modelos de cada rubro
CREATE TABLE IF NOT EXISTS productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    categoria_id INT NOT NULL,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    titulo VARCHAR(100) NOT NULL,
    descripcion VARCHAR(500) NULL,
    precio INT UNSIGNED NULL COMMENT 'En guaraníes. Con precio se vende en la tienda; sin precio se consulta por WhatsApp',
    descuento TINYINT UNSIGNED NULL COMMENT 'Porcentaje que se le resta al precio en la tienda. NULL: sin descuento',
    stock INT UNSIGNED NULL COMMENT 'Unidades para vender en la tienda. NULL: no se controla',
    imagen VARCHAR(255) NULL COMMENT 'Archivo en public/assets/img/productos/',
    orden INT NOT NULL DEFAULT 0,
    activo BOOLEAN NOT NULL DEFAULT TRUE,
    CONSTRAINT fk_productos_categoria FOREIGN KEY (categoria_id) REFERENCES categorias (id),
    CONSTRAINT chk_productos_precio CHECK (precio > 0),
    CONSTRAINT chk_productos_descuento CHECK (descuento BETWEEN 1 AND 99)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mensajes del formulario de contacto
CREATE TABLE IF NOT EXISTS consultas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL COMMENT 'Solo si la persona había iniciado sesión',
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(50) NULL,
    email VARCHAR(100) NULL,
    servicio VARCHAR(50) NULL,
    mensaje TEXT NOT NULL,
    estado ENUM('nueva', 'respondida', 'archivada') NOT NULL DEFAULT 'nueva',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_consultas_estado_fecha (estado, fecha),
    CONSTRAINT fk_consultas_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Compras de la tienda
CREATE TABLE IF NOT EXISTS pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL COMMENT 'Solo si la persona había iniciado sesión',
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(50) NOT NULL,
    latitud DECIMAL(9,6) NULL COMMENT 'Adónde entregar, si lo marcó en el mapa',
    longitud DECIMAL(9,6) NULL,
    estado ENUM('pendiente', 'pagado', 'enviado', 'entregado', 'cancelado') NOT NULL DEFAULT 'pendiente',
    cancelado_por ENUM('cliente', 'sin_pago') NULL COMMENT 'NULL en un cancelado: lo canceló la empresa',
    vence TIMESTAMP NULL COMMENT 'Si no paga hasta acá, se cancela solo. NULL: no vence',
    pago_archivo VARCHAR(60) NULL COMMENT 'Comprobante, en storage/pagos/',
    pago_fecha TIMESTAMP NULL COMMENT 'Cuándo subió el comprobante',
    pago_rechazado BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Se le pidió otro comprobante',
    pagado_fecha TIMESTAMP NULL COMMENT 'Cuándo la empresa confirmó el pago',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_pedidos_estado_fecha (estado, fecha),
    CONSTRAINT fk_pedidos_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- El nombre se copia para que el pedido no cambie si después se edita o borra el producto
CREATE TABLE IF NOT EXISTS pedido_productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pedido_id INT NOT NULL,
    producto_id INT NULL,
    nombre VARCHAR(100) NOT NULL,
    precio INT UNSIGNED NULL COMMENT 'Precio por unidad al momento del pedido',
    cantidad INT UNSIGNED NOT NULL,
    reservado INT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'Unidades descontadas del stock por este pedido',
    CONSTRAINT fk_pedido_productos_pedido FOREIGN KEY (pedido_id) REFERENCES pedidos (id) ON DELETE CASCADE,
    CONSTRAINT fk_pedido_productos_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE SET NULL,
    CONSTRAINT chk_pedido_productos_cantidad CHECK (cantidad > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Pedidos de presupuesto de Equipamientos, lo que se hace a medida
CREATE TABLE IF NOT EXISTS presupuestos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NULL COMMENT 'NULL si preguntó por una categoría o si el producto ya no está',
    producto VARCHAR(100) NOT NULL COMMENT 'El nombre se copia, por si después se edita o borra',
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(50) NOT NULL,
    ciudad VARCHAR(100) NULL,
    instalacion BOOLEAN NULL COMMENT 'NULL: todavía no sabe',
    estado ENUM('nuevo', 'presupuestado', 'aceptado', 'perdido') NOT NULL DEFAULT 'nuevo',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_presupuestos_estado_fecha (estado, fecha),
    CONSTRAINT fk_presupuestos_producto FOREIGN KEY (producto_id) REFERENCES productos (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Fotos de obras
CREATE TABLE IF NOT EXISTS galeria (
    id INT AUTO_INCREMENT PRIMARY KEY,
    imagen VARCHAR(255) NOT NULL UNIQUE COMMENT 'Archivo en public/assets/img/galeria/',
    descripcion VARCHAR(150) NULL,
    en_portada BOOLEAN NOT NULL DEFAULT FALSE COMMENT 'Aparece en el carrusel del inicio',
    orden INT NOT NULL DEFAULT 0,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Solo guarda lo que se cambió: los valores originales están en config/ajustes.php
CREATE TABLE IF NOT EXISTS ajustes (
    clave VARCHAR(50) PRIMARY KEY,
    valor TEXT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Quién hizo qué en el panel y cuándo
CREATE TABLE IF NOT EXISTS historial (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario_id INT NULL COMMENT 'NULL: la cuenta ya se borró',
    nombre VARCHAR(100) NOT NULL COMMENT 'Copia: se sigue sabiendo quién fue aunque se borre la cuenta',
    usuario VARCHAR(50) NOT NULL,
    tipo VARCHAR(20) NOT NULL COMMENT 'Historial::TIPOS',
    que VARCHAR(255) NOT NULL,
    detalle TEXT NULL COMMENT 'Qué había y qué quedó, un dato por renglón',
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_historial_fecha (fecha),
    INDEX idx_historial_usuario (usuario),
    CONSTRAINT fk_historial_usuario FOREIGN KEY (usuario_id) REFERENCES usuarios (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT IGNORE INTO galeria (imagen, orden) VALUES ('bretescepos.jpg', 1);

-- Catálogo inicial
INSERT IGNORE INTO categorias (nombre, etiqueta, icono, descripcion, consulta, orden) VALUES
    ('Cepos', 'CEPOS', 'fa-lock', 'Cepos de sujeción para vacunación, revisión veterinaria y tratamiento del ganado con máxima seguridad.', 'Consulta sobre cepos', 1),
    ('Básculas', 'BÁSCULAS', 'fa-weight', 'Básculas de precisión exacta para el pesaje de ganado. Modelos fijos y móviles disponibles.', 'Consulta sobre basculas', 2),
    ('Forrajeras de Metal', 'FORRAJERAS', 'fa-seedling', 'Forrajeras metálicas de alta resistencia para almacenamiento y distribución eficiente de forraje en establecimientos ganaderos.', 'Consulta sobre forrajeras de metal', 3),
    ('Portones de Madera', 'PORTONES', 'fa-door-open', 'Portones de madera robusta para accesos de establecimientos rurales, corrales y propiedades. Distintos tamaños y estilos disponibles.', 'Consulta sobre portones de madera', 4),
    ('Bisagras', 'BISAGRAS', 'fa-door-closed', 'Bisagras de alta resistencia para portones y corrales ganaderos. Distintos modelos y tamaños disponibles.', 'Consulta sobre bisagras', 5);

SET @categoria = (SELECT id FROM categorias WHERE nombre = 'Cepos');
INSERT IGNORE INTO productos (categoria_id, nombre, titulo, imagen, orden) VALUES
    (@categoria, 'Cepo Modelo A', 'MODELO A', 'cepos1.jpg', 1),
    (@categoria, 'Cepo Modelo B', 'MODELO B', 'cepos2.jpg', 2),
    (@categoria, 'Cepo Modelo C', 'MODELO C', 'cepos3.jpg', 3),
    (@categoria, 'Cepo Modelo D', 'MODELO D', 'cepos4.jpg', 4);

SET @categoria = (SELECT id FROM categorias WHERE nombre = 'Básculas');
INSERT IGNORE INTO productos (categoria_id, nombre, titulo, imagen, orden) VALUES
    (@categoria, 'Báscula Modelo A', 'MODELO A', 'basculas1.jpg', 1),
    (@categoria, 'Báscula Modelo B', 'MODELO B', 'basculas2.jpg', 2),
    (@categoria, 'Báscula Modelo C', 'MODELO C', 'basculas3.jpg', 3),
    (@categoria, 'Báscula Modelo D', 'MODELO D', 'basculas4.jpg', 4);

SET @categoria = (SELECT id FROM categorias WHERE nombre = 'Forrajeras de Metal');
INSERT IGNORE INTO productos (categoria_id, nombre, titulo, imagen, orden) VALUES
    (@categoria, 'Forrajera Modelo A', 'MODELO A', 'forrajera1.jpg', 1),
    (@categoria, 'Forrajera Modelo B', 'MODELO B', 'forrajera2.jpg', 2),
    (@categoria, 'Forrajera Modelo C', 'MODELO C', 'forrajera3.jpg', 3),
    (@categoria, 'Forrajera Modelo D', 'MODELO D', 'forrajera4.jpg', 4);

SET @categoria = (SELECT id FROM categorias WHERE nombre = 'Portones de Madera');
INSERT IGNORE INTO productos (categoria_id, nombre, titulo, imagen, orden) VALUES
    (@categoria, 'Portón Modelo A', 'MODELO A', 'porton1.jpg', 1),
    (@categoria, 'Portón Modelo B', 'MODELO B', 'porton2.jpg', 2),
    (@categoria, 'Portón Modelo C', 'MODELO C', 'porton3.jpg', 3),
    (@categoria, 'Portón Modelo D', 'MODELO D', 'porton4.jpg', 4);

SET @categoria = (SELECT id FROM categorias WHERE nombre = 'Bisagras');
INSERT IGNORE INTO productos (categoria_id, nombre, titulo, imagen, orden) VALUES
    (@categoria, 'Bisagra Modelo A', 'MODELO A', 'bisagra1.jpg', 1),
    (@categoria, 'Bisagra Modelo B', 'MODELO B', 'bisagra2.jpg', 2),
    (@categoria, 'Bisagra Modelo C', 'MODELO C', 'bisagra3.jpg', 3),
    (@categoria, 'Bisagra Modelo D', 'MODELO D', 'bisagra4.jpg', 4);
