-- Base de datos del vivero Raíz Verde
-- Para usarla: abrir phpMyAdmin (XAMPP) > pestaña "Importar" > elegir este archivo > Importar.

CREATE DATABASE IF NOT EXISTS vivero CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE vivero;

-- Se borran las tablas si ya existían (primero las que dependen de otras)
DROP TABLE IF EXISTS detalle_pedido;
DROP TABLE IF EXISTS pedidos;
DROP TABLE IF EXISTS plantas;
DROP TABLE IF EXISTS usuarios;

-- ---------- Usuarios ----------
-- rol puede ser: cliente, empleado o administrador
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellidos VARCHAR(80) NOT NULL,
    correo VARCHAR(100) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    rol VARCHAR(20) NOT NULL DEFAULT 'cliente'
);

-- ---------- Plantas ----------
-- categoria: interior, exterior, suculentas, hierbas o macetas
-- color: es la clase CSS del fondo de la foto (verde, verde-claro, azul, beige, lila)
CREATE TABLE plantas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    categoria VARCHAR(20) NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    existencias INT NOT NULL DEFAULT 0,
    tamano VARCHAR(50),
    descripcion TEXT,
    cuidados TEXT,
    imagen VARCHAR(50) NOT NULL DEFAULT 'hojas.svg',
    color VARCHAR(20) NOT NULL DEFAULT 'verde',
    destacada TINYINT NOT NULL DEFAULT 0
);

-- ---------- Pedidos ----------
-- estado puede ser: pendiente, en camino o entregado
CREATE TABLE pedidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    fecha DATETIME NOT NULL,
    total DECIMAL(10,2) NOT NULL,
    estado VARCHAR(20) NOT NULL DEFAULT 'pendiente',
    FOREIGN KEY (id_usuario) REFERENCES usuarios(id)
);

-- Cada renglón de un pedido (qué planta y cuántas)
CREATE TABLE detalle_pedido (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_pedido INT NOT NULL,
    id_planta INT NOT NULL,
    cantidad INT NOT NULL,
    precio DECIMAL(8,2) NOT NULL,
    FOREIGN KEY (id_pedido) REFERENCES pedidos(id),
    FOREIGN KEY (id_planta) REFERENCES plantas(id)
);

-- ---------- Datos de ejemplo ----------

-- Contraseñas de prueba:
--   admin@raizverde.com      -> admin1234
--   empleado@raizverde.com   -> empleado1234
--   cliente@raizverde.com    -> cliente1234
INSERT INTO usuarios (nombre, apellidos, correo, contrasena, rol) VALUES
('Ana', 'Administradora', 'admin@raizverde.com', '$2y$10$0oo0WQWcd/Vsysx74Hb/4uRWpMqLSOJOkqtZvQ3VSQy91c7LwM.Ai', 'administrador'),
('Luis', 'Empleado', 'empleado@raizverde.com', '$2y$10$6p7FmFQ2RyiOOtZK8XOpfujFzhlBmdxSN54R2O2SQIuax/YLaxZRK', 'empleado'),
('María', 'López Hernández', 'cliente@raizverde.com', '$2y$10$Rmy6HydJsIGjmojhIzEmBuQhiCFy/X1fxu0eT2oFPWpz3t79omoD2', 'cliente');

INSERT INTO plantas (nombre, categoria, precio, existencias, tamano, descripcion, cuidados, imagen, color, destacada) VALUES
('Monstera deliciosa', 'interior', 350.00, 12, 'Mediano (40 – 60 cm)', 'Planta tropical de hojas grandes y perforadas, ideal para dar un toque verde a salas y oficinas.', 'Luz: indirecta brillante · Riego: una vez por semana', 'hojas.svg', 'verde', 1),
('Sansevieria', 'interior', 180.00, 20, 'Mediano (30 – 50 cm)', 'Planta muy resistente de hojas largas y firmes. Tolera la falta de luz y de riego.', 'Luz: poca o indirecta · Riego: cada dos semanas', 'hojas.svg', 'verde-claro', 0),
('Echeveria', 'suculentas', 60.00, 30, 'Chico (8 – 12 cm)', 'Suculenta en forma de rosa con hojas gruesas de color azul verdoso.', 'Luz: sol directo · Riego: cada 10 días', 'suculenta.svg', 'azul', 1),
('Cactus barril', 'suculentas', 90.00, 0, 'Chico (10 – 15 cm)', 'Cactus redondo con espinas doradas. Crece muy lento y casi no necesita cuidados.', 'Luz: sol directo · Riego: una vez al mes', 'cactus.svg', 'beige', 0),
('Albahaca', 'hierbas', 35.00, 25, 'Chico (15 – 20 cm)', 'Hierba aromática para cocinar. Sus hojas se pueden cortar y usar frescas.', 'Luz: sol directo · Riego: cada 2 o 3 días', 'pinchos.svg', 'verde', 1),
('Helecho Boston', 'exterior', 140.00, 8, 'Mediano (40 cm)', 'Helecho de hojas largas y caídas, perfecto para colgar en un lugar con sombra.', 'Luz: sombra o media sombra · Riego: mantener la tierra húmeda', 'hojas.svg', 'verde-claro', 0),
('Aloe vera', 'suculentas', 75.00, 15, 'Mediano (25 – 35 cm)', 'Suculenta de hojas gruesas que guardan un gel muy usado para el cuidado de la piel.', 'Luz: sol directo o luz brillante · Riego: cada 2 semanas', 'suculenta.svg', 'azul', 0),
('Lavanda', 'exterior', 65.00, 18, 'Chico (20 – 30 cm)', 'Planta con flores moradas de aroma muy agradable que atrae a las abejas.', 'Luz: sol directo · Riego: poco, dejar secar la tierra entre riegos', 'pinchos.svg', 'lila', 0);
