
CREATE DATABASE CarShop;
USE CarShop;


CREATE TABLE autos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    marca VARCHAR(120) NOT NULL,
    modelo VARCHAR(120) NOT NULL,
    año INT NOT NULL,
    descripcion TEXT,
    precio DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    imagen VARCHAR(255),
    stock INT NOT NULL DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

Tabla: pedidos

CREATE TABLE pedidos (
    id INT PRIMARY KEY AUTO_INCREMENT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(12,2) NOT NULL,
    estado ENUM('pendiente','completado','cancelado') DEFAULT 'pendiente'
) ENGINE=InnoDB;

Tabla: items_pedido

CREATE TABLE items_pedido (
    id INT PRIMARY KEY AUTO_INCREMENT,
    pedido_id INT NOT NULL,
    auto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,

    FOREIGN KEY (pedido_id) REFERENCES pedidos(id) ON DELETE CASCADE,
    FOREIGN KEY (auto_id) REFERENCES autos(id) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERTAR AUTOS 

INSERT INTO autos (marca, modelo, anio, descripcion, precio, imagen, stock) VALUES
('Toyota', 'Corolla', 2020, 'Sedán económico y confiable', 250000, 'imagenes/corolla.jpg', 5),
('Honda', 'Civic', 2021, 'Motor eficiente, estilo deportivo', 320000, 'imagenes/civic.jpg', 3),
('Mazda', 'CX-5', 2019, 'SUV completa para familia', 450000, 'imagenes/cx5.jpg', 2);


USE CarShop;

-- Tabla usuarios (login)

CREATE TABLE usuarios (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(120) NOT NULL,
  email VARCHAR(255) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  rol ENUM('admin','user') DEFAULT 'user',
  creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;






