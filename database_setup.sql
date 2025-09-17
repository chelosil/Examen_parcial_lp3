-- Script para crear la base de datos y tabla
-- Examen Parcial LP3 - Compatible con XAMPP

-- Crear base de datos
CREATE DATABASE IF NOT EXISTS parcial_lp3 ;
CHARACTER SET utf8mb4 

-- Usar la base de datos
USE parcial_lp3;

-- Crear tabla de contactos
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    mensaje TEXT NOT NULL,
    fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertar datos
INSERT INTO contactos (nombre, telefono, mensaje) VALUES 
('Juan Pérez', '1234567890', 'Este es un mensaje de ejemplo'),
('María García', '0987654321', 'Otro mensaje de prueba'),
('Carlos López', '1122334455', 'Tercer mensaje de ejemplo');
