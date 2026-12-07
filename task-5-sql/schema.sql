-- Tarea 5: Diseño de Base de Datos
-- Entidades: Producto, Categoría, Proveedor

CREATE TABLE categorias (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE proveedores (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100) UNIQUE,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE productos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    precio DECIMAL(10, 2) NOT NULL CHECK (precio >= 0),
    stock INT NOT NULL DEFAULT 0 CHECK (stock >= 0),
    estado ENUM('activo', 'inactivo') DEFAULT 'activo',
    categoria_id INT NOT NULL,
    proveedor_id INT,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    fecha_actualizacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id) ON DELETE RESTRICT,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id) ON DELETE SET NULL,
    INDEX idx_categoria (categoria_id),
    INDEX idx_estado (estado)
);

-- Datos de ejemplo
INSERT INTO categorias (nombre, descripcion) VALUES
('Electrónica', 'Dispositivos electrónicos'),
('Hogar', 'Artículos para el hogar');

INSERT INTO proveedores (nombre, contacto, telefono, email) VALUES
('Proveedor A', 'Juan Pérez', '5551234567', 'juan@proveedora.com'),
('Proveedor B', 'María López', '5557654321', 'maria@proveedorb.com');

INSERT INTO productos (nombre, descripcion, precio, stock, estado, categoria_id, proveedor_id) VALUES
('Laptop', 'Laptop 15 pulgadas', 15000.00, 10, 'activo', 1, 1),
('Silla', 'Silla ergonómica', 2500.00, 25, 'activo', 2, 2);

-- Consultas de ejemplo
-- 1. Productos activos con su categoría
SELECT p.nombre, p.precio, c.nombre AS categoria
FROM productos p
JOIN categorias c ON p.categoria_id = c.id
WHERE p.estado = 'activo';

-- 2. Conteo por categoría
SELECT c.nombre, COUNT(p.id) AS total
FROM categorias c
LEFT JOIN productos p ON p.categoria_id = c.id
GROUP BY c.nombre;
