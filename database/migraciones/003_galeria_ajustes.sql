-- Para bases creadas antes de estas secciones: rol de editor, galería y datos del sitio.
ALTER TABLE usuarios
    MODIFY COLUMN rol ENUM('cliente', 'editor', 'admin') NOT NULL DEFAULT 'cliente';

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

INSERT IGNORE INTO galeria (imagen, orden) VALUES ('bretescepos.jpg', 1);
