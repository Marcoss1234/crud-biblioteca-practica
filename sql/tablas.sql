-- Tablas de la tarea "Crud Clase" (biblioteca). Contraseña de todos los usuarios: secret0
CREATE TABLE generos (
    id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nombre  VARCHAR(50) UNIQUE NOT NULL,
    color   CHAR(7) NOT NULL
);

CREATE TABLE usuarios (
    id        INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email     VARCHAR(150) unique NOT NULL,
    password  VARCHAR(255) NOT NULL,
    perfil    TINYINT(1)   NOT NULL DEFAULT 0,   -- 1 = admin, 0 = normal
    CONSTRAINT ck_usuarios_perfil CHECK (perfil IN (0, 1))
);

CREATE TABLE libros (
    id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    titulo        VARCHAR(200) NOT NULL,
    sinopsis      TEXT         NOT NULL,
    disponible    ENUM('Si', 'No') NOT NULL DEFAULT 'No',
    portada       VARCHAR(255) NULL,
    created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    genero_id     INT UNSIGNED NOT NULL,
    usuario_id    INT UNSIGNED NOT NULL,
    CONSTRAINT fk_libros_genero FOREIGN KEY (genero_id)
        REFERENCES generos(id) ON DELETE CASCADE ON UPDATE CASCADE,
    CONSTRAINT fk_libros_usuario FOREIGN KEY (usuario_id)
        REFERENCES usuarios(id) ON DELETE CASCADE ON UPDATE CASCADE
);

-- Usuarios: admin@biblioteca.test y lucia@biblioteca.test son admin (perfil 1);
-- pedro@, ana@ y javier@biblioteca.test son normales (perfil 0).
