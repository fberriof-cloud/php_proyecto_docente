

CREATE DATABASE IF NOT EXISTS proyecto_docentes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

USE proyecto_docentes;

CREATE TABLE IF NOT EXISTS docentes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telefono VARCHAR(20) NOT NULL,
    blog VARCHAR(255),
    profesional VARCHAR(150) NOT NULL,
    escalafon VARCHAR(50) NOT NULL,
    idioma VARCHAR(50) NOT NULL,
    aniosExperiencia INT NOT NULL,
    areaTrabajo VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    reset_token VARCHAR(64) NULL,
    reset_token_expiry DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_email (email),
    INDEX idx_reset_token (reset_token)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


INSERT INTO docentes (nombre, apellidos, email, telefono, blog, profesional, escalafon, idioma, aniosExperiencia, areaTrabajo, password) VALUES
('Juan', 'Pérez García', 'juan.perez@example.com', '3001234567', 'https://juanperez.blog', 'Ingeniero de Sistemas', 'Senior', 'Español', 10, 'Desarrollo Web', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('María', 'González López', 'maria.gonzalez@example.com', '3007654321', 'https://mariagonzalez.com', 'Licenciada en Matemáticas', 'Junior', 'Inglés', 5, 'Matemáticas', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'),
('Carlos', 'Rodríguez Martínez', 'carlos.rodriguez@example.com', '3009876543', 'https://carlosdev.com', 'Ingeniero de Software', 'Mid-level', 'Español', 7, 'Programación', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');