CREATE DATABASE IF NOT EXISTS CasoEstudioNaves
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE CasoEstudioNaves;

CREATE TABLE IF NOT EXISTS Usuarios (
  IDUSUARIO INT AUTO_INCREMENT PRIMARY KEY,
  NOMBREUSUARIO VARCHAR(50) NOT NULL UNIQUE,
  CLAVE VARCHAR(255) NOT NULL,
  NOMBRECOMPLETO VARCHAR(100) NOT NULL
) ENGINE=InnoDB;

-- Usuario de prueba: admin / Galaxia2026
INSERT IGNORE INTO Usuarios (NOMBREUSUARIO, CLAVE, NOMBRECOMPLETO) VALUES
('admin', '$2y$10$tx8HlOexUS2gh8Aq7Hu/JOhJedZXcUsFqvStonjpgv.pEU6cPuHP2', 'Comandante Admin');

-- El estudiante crea la tabla NavesSistema segun el caso de estudio
-- (IDNAVE, NOMBRENAVE, MODELO, CAPACIDAD, ESTADO, PILOTOASIGNADO, DESTINO, FECHASALIDA)
-- y los tres INSERT iniciales (Nebula X1, Titan Z4, Orion V2).
