
CREATE DATABASE IF NOT EXISTS mi_clinica
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE mi_clinica;

CREATE TABLE diagnostico (
    id_diagno INT AUTO_INCREMENT PRIMARY KEY,
    descri_internacion TEXT NOT NULL,
    diagnostico_principal VARCHAR(100) NOT NULL DEFAULT 'en curso',
    costo_adicional FLOAT NOT NULL DEFAULT 0
);

CREATE TABLE paciente (
    id_pac INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    id_diagno INT NOT NULL,
    foto VARCHAR(100) NOT NULL DEFAULT 'sin_foto.png',
    obra_social VARCHAR(100) NOT NULL DEFAULT 'ninguna'
);

CREATE TABLE consulta (
    id_consulta INT AUTO_INCREMENT PRIMARY KEY,
    id_pac INT NOT NULL,
    monto_total FLOAT NOT NULL,
    nivel_urgencia VARCHAR(50) NOT NULL DEFAULT 'baja'
);
