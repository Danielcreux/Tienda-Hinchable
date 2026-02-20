PRAGMA foreign_keys = ON;

-- ==========================
-- TABLA USUARIOS
-- ==========================
CREATE TABLE usuarios (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    email TEXT UNIQUE NOT NULL,
    created_at DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- ==========================
-- TABLA CATEGORIAS
-- ==========================
CREATE TABLE categorias (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL UNIQUE
);

-- ==========================
-- TABLA PRODUCTOS
-- ==========================
CREATE TABLE productos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    nombre TEXT NOT NULL,
    descripcion TEXT,
    precio REAL NOT NULL,
    stock INTEGER NOT NULL,
    categoria_id INTEGER,
    imagen TEXT,
    FOREIGN KEY (categoria_id) REFERENCES categorias(id)
);

DROP TABLE IF EXISTS producto_variantes;

CREATE TABLE producto_variantes (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    producto_id INTEGER NOT NULL,
    talla TEXT,
    color TEXT,
    precio REAL NOT NULL,
    stock INTEGER NOT NULL,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
);

-- ==========================
-- TABLA PEDIDOS
-- ==========================
CREATE TABLE pedidos (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    usuario_id INTEGER,
    total REAL DEFAULT 0,
    estado TEXT DEFAULT 'pendiente',
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);



-- ==========================
-- TABLA DETALLE PEDIDO
-- ==========================
CREATE TABLE pedido_detalle (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    pedido_id INTEGER,
    producto_id INTEGER,
    cantidad INTEGER,
    precio_unitario REAL,
    subtotal REAL,
    FOREIGN KEY (pedido_id) REFERENCES pedidos(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- ==========================
-- DATOS INICIALES
-- ==========================
INSERT INTO categorias (nombre) VALUES
('flotadores'),
('piscinas'),
('seguridad'),
('juguetes');

INSERT INTO productos (nombre, descripcion, precio, stock, categoria_id, imagen) VALUES
('Flotador Flamenco Gigante','Ideal para piscina y playa',29.99,20,1,'flotador-flamenco.jpg'),
('Piscina Familiar XL','Piscina grande para jardín',119.99,10,2,'piscina-familiar.jpg'),
('Chaleco Infantil','Chaleco de seguridad para niños',19.99,30,3,'chaleco-amarillo.jpg'),
('Pistola de Agua','Diversión asegurada',14.99,25,4,'pistola-agua.jpg');

-- Insertar datos de ejemplo para los productos existentes
-- Para Flotador Flamenco (ID: 1)
INSERT INTO producto_variantes (producto_id, talla, color, precio, stock) VALUES
(1, 'Único', 'Rosa', 29.99, 10),
(1, 'Único', 'Amarillo', 29.99, 8),
(1, 'Único', 'Fucsia', 32.99, 5);

-- Para Chaleco Infantil (ID: 3)
INSERT INTO producto_variantes (producto_id, talla, color, precio, stock) VALUES
(3, 'S', 'Azul', 19.99, 5),
(3, 'M', 'Azul', 19.99, 7),
(3, 'L', 'Azul', 19.99, 4),
(3, 'S', 'Rojo', 19.99, 3),
(3, 'M', 'Rojo', 19.99, 6),
(3, 'L', 'Rojo', 19.99, 2);

-- Para productos sin variantes, crear una variante por defecto
INSERT INTO producto_variantes (producto_id, talla, color, precio, stock) 
SELECT id, 'Único', 'Estándar', precio, stock FROM productos WHERE id NOT IN (SELECT DISTINCT producto_id FROM producto_variantes);