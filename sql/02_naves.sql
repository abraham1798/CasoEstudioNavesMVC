USE CasoEstudioNaves;
SET NAMES utf8mb4;

CREATE TABLE IF NOT EXISTS NavesSistema (
    IDNAVE BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    NOMBRENAVE VARCHAR(50) NOT NULL,
    MODELO VARCHAR(50) NOT NULL,
    CAPACIDAD INT NOT NULL,
    ESTADO VARCHAR(20) NOT NULL,
    PILOTOASIGNADO VARCHAR(50) NULL,
    DESTINO VARCHAR(50) NULL,
    FECHASALIDA DATETIME NULL
) ENGINE=InnoDB;

-- En una segunda importación se conservan las misiones que ya se asignaron.
INSERT INTO NavesSistema (NOMBRENAVE, MODELO, CAPACIDAD, ESTADO)
SELECT 'Nebula X1', 'Exploradora', 8, 'Disponible'
WHERE NOT EXISTS (SELECT 1 FROM NavesSistema WHERE NOMBRENAVE = 'Nebula X1');

INSERT INTO NavesSistema (NOMBRENAVE, MODELO, CAPACIDAD, ESTADO)
SELECT 'Titan Z4', 'Carga', 20, 'Mantenimiento'
WHERE NOT EXISTS (SELECT 1 FROM NavesSistema WHERE NOMBRENAVE = 'Titan Z4');

INSERT INTO NavesSistema (NOMBRENAVE, MODELO, CAPACIDAD, ESTADO)
SELECT 'Orion V2', 'Combate', 5, 'Disponible'
WHERE NOT EXISTS (SELECT 1 FROM NavesSistema WHERE NOMBRENAVE = 'Orion V2');

DROP PROCEDURE IF EXISTS sp_consultar_naves;
DROP PROCEDURE IF EXISTS sp_asignar_mision;

DELIMITER $$

CREATE PROCEDURE sp_consultar_naves(IN p_estado VARCHAR(20), IN p_nombre VARCHAR(50))
BEGIN
    SELECT IDNAVE, NOMBRENAVE, MODELO, CAPACIDAD, ESTADO, PILOTOASIGNADO, DESTINO, FECHASALIDA
    FROM NavesSistema
    WHERE (p_estado = '' OR ESTADO = p_estado)
      AND (p_nombre = '' OR LOCATE(p_nombre, NOMBRENAVE) > 0)
    ORDER BY CASE WHEN ESTADO = 'Disponible' THEN 0 ELSE 1 END, NOMBRENAVE, IDNAVE;
END$$

CREATE PROCEDURE sp_asignar_mision(IN p_id BIGINT, IN p_piloto VARCHAR(50), IN p_destino VARCHAR(50))
BEGIN
    UPDATE NavesSistema
    SET ESTADO = 'En misión',
        PILOTOASIGNADO = p_piloto,
        DESTINO = p_destino,
        FECHASALIDA = CURRENT_TIMESTAMP
    WHERE IDNAVE = p_id AND ESTADO = 'Disponible';

    -- Una fila modificada significa que la nave seguía disponible.
    SELECT ROW_COUNT() AS asignadas;
END$$

DELIMITER ;
