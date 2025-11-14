-- Crear base de datos
CREATE DATABASE formulario_inscripcion;

USE formulario_inscripcion;

-- Crear tabla de países
CREATE TABLE paises (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    nacionalidad VARCHAR(100) NOT NULL
);

-- Insertar países
INSERT INTO paises (nombre, nacionalidad) VALUES
('Panamá', 'Panameña'),
('Colombia', 'Colombiana'),
('México', 'Mexicana'),
('Argentina', 'Argentina'),
('España', 'Española'),
('Estados Unidos', 'Estadounidense'),
('Chile', 'Chilena'),
('Perú', 'Peruana'),
('Brasil', 'Brasileña'),
('Costa Rica', 'Costarricense');

-- Crear tabla de temas tecnológicos
CREATE TABLE temas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL
);

-- Insertar temas (incluyendo los 2 nuevos)
INSERT INTO temas (nombre) VALUES
('Desarrollo Web'),
('Desarrollo Móvil'),
('Inteligencia Artificial'),
('Base de Datos'),
('Seguridad Informática'),
('Machine Learning'),
('Cloud Computing'),
('DevOps'),
('Blockchain'),
('Realidad Virtual'),
('Ciencia de Datos'),
('IoT (Internet de las Cosas)');

-- Crear tabla principal de inscripciones
CREATE TABLE inscripciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    sexo ENUM('Masculino', 'Femenino') NOT NULL,
    pais_residencia_id INT NOT NULL,
    nacionalidad_id INT NOT NULL,
    correo VARCHAR(150) NOT NULL,
    celular VARCHAR(20) NOT NULL,
    fecha_evento DATE NOT NULL,
    observaciones TEXT,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (pais_residencia_id) REFERENCES paises(id),
    FOREIGN KEY (nacionalidad_id) REFERENCES paises(id)
);

-- Tabla para relación muchos a muchos (inscripciones - temas)
CREATE TABLE inscripciones_temas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    inscripcion_id INT,
    tema_id INT,
    FOREIGN KEY (inscripcion_id) REFERENCES inscripciones(id) ON DELETE CASCADE,
    FOREIGN KEY (tema_id) REFERENCES temas(id)
);