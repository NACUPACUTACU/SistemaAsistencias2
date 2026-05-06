-- Crear la base de datos
CREATE DATABASE IF NOT EXISTS sistema_asistencias;
USE sistema_asistencias;

-- Crear tabla de alumnos
CREATE TABLE alumnos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    materia VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Crear tabla de asistencias
CREATE TABLE asistencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    alumno_id INT NOT NULL,
    fecha DATE NOT NULL,
    estado ENUM('presente', 'falta', 'justificado') NOT NULL,
    materia VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (alumno_id) REFERENCES alumnos(id)
);

-- Insertar algunos alumnos de ejemplo para cada materia
INSERT INTO alumnos (nombre, materia) VALUES
-- Ingeniería en Software
('Juan Pérez', 'ingenieria'),
('María García', 'ingenieria'),
('Carlos López', 'ingenieria'),
('Ana Martínez', 'ingenieria'),
('Pedro Sánchez', 'ingenieria'),
('Lucía Rodríguez', 'ingenieria'),
('Daniel González', 'ingenieria'),
('Emma Vázquez', 'ingenieria'),
('Javier Morales', 'ingenieria'),
('Valeria Castillo', 'ingenieria'),

-- Base de Datos
('Laura Torres', 'bases'),
('Roberto Méndez', 'bases'),
('Sofia Ramírez', 'bases'),
('Diego Castro', 'bases'),
('Carmen Ortiz', 'bases'),
('Andrés Guzmán', 'bases'),
('Marina López', 'bases'),
('Francisco Ruiz', 'bases'),
('Carolina Herrera', 'bases'),
('Hugo Martín', 'bases'),

-- Simulación
('Fernando Ruiz', 'simulacion'),
('Patricia Flores', 'simulacion'),
('Alejandro Díaz', 'simulacion'),
('Isabel Vargas', 'simulacion'),
('Miguel Ángel Torres', 'simulacion'),
('Paula Jiménez', 'simulacion'),
('Sebastián Mora', 'simulacion'),
('Diana Vega', 'simulacion'),
('Raúl Mendoza', 'simulacion'),
('Julia Santos', 'simulacion'),

-- Programación 3D
('Valentina Cruz', 'programacion3d'),
('Ricardo Morales', 'programacion3d'),
('Andrea Jiménez', 'programacion3d'),
('José Luis Herrera', 'programacion3d'),
('Gabriela Mendoza', 'programacion3d'),
('Marco Antonio Solis', 'programacion3d'),
('Adriana Luna', 'programacion3d'),
('Eduardo Ponce', 'programacion3d'),
('Natalia Reyes', 'programacion3d'),
('Rodrigo Valencia', 'programacion3d');
