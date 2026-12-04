-- Exportación completa de SportVibes
-- Fecha: 2026-12-04 10:12:41
-- Incluye esquema + datos

PRAGMA foreign_keys = ON;

-- Tabla: carrito
DROP TABLE IF EXISTS carrito;
CREATE TABLE "carrito" (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
  talla_id INTEGER NOT NULL REFERENCES tallas(id),
  cantidad INTEGER NOT NULL DEFAULT 1,
  nombre_personalizado TEXT,
  dorsal INTEGER,
  fuente_personalizada TEXT
);


-- Tabla: categorias
DROP TABLE IF EXISTS categorias;
CREATE TABLE categorias (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          liga_id INTEGER REFERENCES ligas(id) ON DELETE CASCADE,
          nombre TEXT NOT NULL UNIQUE
        , activo INTEGER NOT NULL DEFAULT 1);

INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (1, 1, 'Fútbol mexicano', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (2, 2, 'Fútbol inglés', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (3, 3, 'Fútbol alemán', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (4, 4, 'Fútbol francés', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (5, 5, 'Fútbol italiano', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (6, 6, 'Fútbol brasileño', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (7, 7, 'Fútbol español', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (8, 8, 'Esports', 1);
INSERT INTO categorias (id, liga_id, nombre, activo) VALUES (9, NULL, 'Futbol Holandes', 1);

-- Tabla: categorias_temp
DROP TABLE IF EXISTS categorias_temp;
CREATE TABLE categorias_temp(
  id INT,
  liga_id INT,
  nombre TEXT
);

INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (1, 1, 'Fútbol mexicano');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (2, 2, 'Fútbol inglés');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (3, 3, 'Fútbol alemán');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (4, 4, 'Fútbol francés');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (5, 5, 'Fútbol italiano');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (6, 6, 'Fútbol brasileño');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (7, 7, 'Fútbol español');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (8, 8, 'Esports');
INSERT INTO categorias_temp (id, liga_id, nombre) VALUES (9, NULL, 'Futbol Holandes');

-- Tabla: consulta_respuestas
DROP TABLE IF EXISTS consulta_respuestas;
CREATE TABLE consulta_respuestas (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  consulta_id INTEGER NOT NULL REFERENCES consultas(id) ON DELETE CASCADE,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
  mensaje TEXT NOT NULL,
  fecha TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (1, 1, 5, 'Tu pedido sale hoy mismo.', '2026-11-26 16:48:44');
INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (2, 2, 5, 'no te va a llegar ni verga', '2026-11-27 02:17:48');
INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (3, 2, 5, 'wefew', '2026-12-03 16:02:20');
INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (4, 3, 5, 'nonono', '2026-12-03 16:12:14');
INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (5, 4, 5, 'pronto', '2026-12-04 08:06:32');
INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (6, 4, 5, 'pronto', '2026-12-04 08:06:43');
INSERT INTO consulta_respuestas (id, consulta_id, usuario_id, mensaje, fecha) VALUES (7, 4, 5, 'pronto', '2026-12-04 08:08:38');

-- Tabla: consultas
DROP TABLE IF EXISTS consultas;
CREATE TABLE consultas (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  folio TEXT NOT NULL UNIQUE,
  pedido_id INTEGER REFERENCES pedidos(id) ON DELETE SET NULL,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
  mensaje TEXT NOT NULL,
  fecha TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  atendida INTEGER NOT NULL DEFAULT 0
);

INSERT INTO consultas (id, folio, pedido_id, usuario_id, mensaje, fecha, atendida) VALUES (1, 'C-20261126-67007E', NULL, 1, 'Â¿CuÃ¡ndo llegarÃ¡ mi pedido?', '2026-11-26 16:48:14', 1);
INSERT INTO consultas (id, folio, pedido_id, usuario_id, mensaje, fecha, atendida) VALUES (2, 'C-20261126-098766', 5, 1, 'no me llego mi pedido que puedo hacer?', '2026-11-27 02:17:05', 1);
INSERT INTO consultas (id, folio, pedido_id, usuario_id, mensaje, fecha, atendida) VALUES (3, 'C-20261203-CEB365', 11, 1, 'la talla no corresponde', '2026-12-03 16:09:43', 1);
INSERT INTO consultas (id, folio, pedido_id, usuario_id, mensaje, fecha, atendida) VALUES (4, 'C-20261204-A3D8DE', NULL, 1, 'cuando llegara mi pedido?', '2026-12-04 08:06:02', 1);

-- Tabla: direcciones
DROP TABLE IF EXISTS direcciones;
CREATE TABLE direcciones (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  calle TEXT NOT NULL,
  numero_ext TEXT,
  colonia TEXT NOT NULL,
  codigo_postal TEXT NOT NULL,
  ciudad TEXT NOT NULL,
  estado TEXT NOT NULL,
  referencia TEXT
);

INSERT INTO direcciones (id, usuario_id, calle, numero_ext, colonia, codigo_postal, ciudad, estado, referencia) VALUES (1, 1, 'Av. Reforma', 123, 'Juárez', 06600, 'Ciudad de México', 'CDMX', 'Portón azul');
INSERT INTO direcciones (id, usuario_id, calle, numero_ext, colonia, codigo_postal, ciudad, estado, referencia) VALUES (2, 6, 'Corfu', 417, 'Valles del Nazas', 27083, 'Torreon', 'Coahuila', 'Casa blanca a un lado de una tienda');
INSERT INTO direcciones (id, usuario_id, calle, numero_ext, colonia, codigo_postal, ciudad, estado, referencia) VALUES (3, 1, 'Corfu', 417, 'Valles del Nazas', 27083, 'Torreon', 'Coahuila', 'Casa blanca a un lado de una tienda');

-- Tabla: historial_estados
DROP TABLE IF EXISTS historial_estados;
CREATE TABLE historial_estados (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pedido_id INTEGER NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
  estado TEXT NOT NULL,
  fecha TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id)
);

INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (1, 1, 'pagado', '2026-11-26 16:48:13', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (2, 1, 'enviado', '2026-11-26 16:48:43', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (3, 2, 'cancelado', '2026-11-26 16:49:19', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (4, 3, 'cancelado', '2026-11-26 16:51:45', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (5, 4, 'pagado', '2026-11-26 17:30:03', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (6, 5, 'pagado', '2026-11-27 02:16:33', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (7, 6, 'pagado', '2026-11-27 05:18:31', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (8, 6, 'enviado', '2026-11-27 05:20:02', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (9, 4, 'enviado', '2026-11-30 18:07:59', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (10, 5, 'enviado', '2026-11-30 18:08:15', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (11, 1, 'entregado', '2026-11-30 18:08:18', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (12, 4, 'entregado', '2026-11-30 18:08:21', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (13, 5, 'entregado', '2026-11-30 18:08:23', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (14, 6, 'en_preparacion', '2026-11-30 18:08:26', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (15, 7, 'pagado', '2026-12-01 05:43:11', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (16, 8, 'pagado', '2026-12-01 15:29:45', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (17, 9, 'pagado', '2026-12-01 16:58:23', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (18, 10, 'pagado', '2026-12-03 08:08:16', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (19, 11, 'pagado', '2026-12-03 08:11:14', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (20, 11, 'en_preparacion', '2026-12-03 15:47:34', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (21, 11, 'enviado', '2026-12-03 15:47:40', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (22, 11, 'entregado', '2026-12-03 15:47:45', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (23, 10, 'en_preparacion', '2026-12-03 16:13:14', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (24, 10, 'enviado', '2026-12-03 16:13:24', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (25, 10, 'entregado', '2026-12-03 16:13:32', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (26, 12, 'pagado', '2026-12-03 18:04:17', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (27, 12, 'en_preparacion', '2026-12-03 18:06:14', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (28, 12, 'enviado', '2026-12-03 18:18:33', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (29, 13, 'pagado', '2026-12-04 08:37:47', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (30, 14, 'pagado', '2026-12-04 08:38:18', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (31, 15, 'pagado', '2026-12-04 08:39:42', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (32, 16, 'pagado', '2026-12-04 08:40:52', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (33, 17, 'pagado', '2026-12-04 08:55:02', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (34, 18, 'pagado', '2026-12-04 08:56:15', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (35, 18, 'en_preparacion', '2026-12-04 08:57:52', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (36, 18, 'enviado', '2026-12-04 08:58:36', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (37, 18, 'enviado', '2026-12-04 09:03:15', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (38, 17, 'en_preparacion', '2026-12-04 09:03:35', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (39, 17, 'enviado', '2026-12-04 09:03:59', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (40, 17, 'entregado', '2026-12-04 09:04:36', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (41, 16, 'en_preparacion', '2026-12-04 09:05:36', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (42, 16, 'enviado', '2026-12-04 09:06:05', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (43, 18, 'enviado', '2026-12-04 09:09:05', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (44, 19, 'pagado', '2026-12-04 09:10:45', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (45, 20, 'pagado', '2026-12-04 09:14:37', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (46, 21, 'pagado', '2026-12-04 09:16:53', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (47, 21, 'en_preparacion', '2026-12-04 09:18:26', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (48, 21, 'enviado', '2026-12-04 09:18:43', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (49, 20, 'en_preparacion', '2026-12-04 09:25:32', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (50, 20, 'enviado', '2026-12-04 09:25:33', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (51, 20, 'entregado', '2026-12-04 09:25:34', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (52, 20, 'en_preparacion', '2026-12-04 09:25:41', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (53, 20, 'enviado', '2026-12-04 09:25:42', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (54, 20, 'entregado', '2026-12-04 09:25:44', 1);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (55, 22, 'pagado', '2026-12-04 09:30:29', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (56, 23, 'pagado', '2026-12-04 09:36:28', 6);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (57, 23, 'en_preparacion', '2026-12-04 09:38:48', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (58, 23, 'enviado', '2026-12-04 09:39:55', 4);
INSERT INTO historial_estados (id, pedido_id, estado, fecha, usuario_id) VALUES (59, 23, 'entregado', '2026-12-04 09:40:22', 4);

-- Tabla: inventario
DROP TABLE IF EXISTS inventario;
CREATE TABLE inventario (
          producto_id INTEGER NOT NULL REFERENCES productos(id) ON DELETE CASCADE,
          talla_id INTEGER NOT NULL REFERENCES tallas(id),
          existencias INTEGER NOT NULL DEFAULT 0,
          PRIMARY KEY (producto_id, talla_id)
        );

INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (1, 1, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (1, 2, 12);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (1, 3, 10);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (1, 4, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (1, 5, 0);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (2, 1, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (2, 2, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (2, 3, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (2, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (2, 5, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (3, 1, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (3, 2, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (3, 3, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (3, 4, 0);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (3, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (4, 1, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (4, 2, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (4, 3, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (4, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (4, 5, 1);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (5, 1, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (5, 2, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (5, 3, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (5, 4, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (5, 5, 0);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (6, 1, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (6, 2, 10);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (6, 3, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (6, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (6, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (7, 1, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (7, 2, 11);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (7, 3, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (7, 4, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (7, 5, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (8, 1, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (8, 2, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (8, 3, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (8, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (8, 5, 0);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (9, 1, 10);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (9, 2, 14);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (9, 3, 12);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (9, 4, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (9, 5, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (10, 1, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (10, 2, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (10, 3, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (10, 4, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (10, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (11, 1, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (11, 2, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (11, 3, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (11, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (11, 5, 1);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (12, 1, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (12, 2, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (12, 3, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (12, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (12, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (13, 1, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (13, 2, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (13, 3, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (13, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (13, 5, 1);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (14, 1, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (14, 2, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (14, 3, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (14, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (14, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (15, 1, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (15, 2, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (15, 3, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (15, 4, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (15, 5, 1);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (16, 1, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (16, 2, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (16, 3, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (16, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (16, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (17, 1, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (17, 2, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (17, 3, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (17, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (17, 5, 1);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (18, 1, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (18, 2, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (18, 3, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (18, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (18, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (19, 1, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (19, 2, 10);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (19, 3, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (19, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (19, 5, 1);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (20, 1, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (20, 2, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (20, 3, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (20, 4, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (20, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (21, 1, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (21, 2, 11);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (21, 3, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (21, 4, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (21, 5, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (22, 1, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (22, 2, 10);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (22, 3, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (22, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (22, 5, 0);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (23, 1, 5);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (23, 2, 8);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (23, 3, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (23, 4, 3);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (23, 5, 2);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (24, 1, 7);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (24, 2, 9);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (24, 3, 6);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (24, 4, 4);
INSERT INTO inventario (producto_id, talla_id, existencias) VALUES (24, 5, 1);

-- Tabla: ligas
DROP TABLE IF EXISTS ligas;
CREATE TABLE "ligas" (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            nombre TEXT NOT NULL UNIQUE,
            activo INTEGER NOT NULL DEFAULT 1,
            mostrar_en_portada INTEGER NOT NULL DEFAULT 0
        );

INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (1, 'Liga MX', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (2, 'Premier League', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (3, 'Bundesliga', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (4, 'Ligue 1', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (5, 'Serie A', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (6, 'Brasil A', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (7, 'La Liga', 1, 1);
INSERT INTO ligas (id, nombre, activo, mostrar_en_portada) VALUES (8, 'Esports', 1, 1);

-- Tabla: ligas_tmp
DROP TABLE IF EXISTS ligas_tmp;
CREATE TABLE ligas_tmp (
                    id INTEGER PRIMARY KEY AUTOINCREMENT,
                    nombre TEXT NOT NULL UNIQUE,
                    activo INTEGER NOT NULL DEFAULT 1
                );

INSERT INTO ligas_tmp (id, nombre, activo) VALUES (1, 'Liga MX', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (2, 'Premier League', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (3, 'Bundesliga', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (4, 'Ligue 1', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (5, 'Serie A', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (6, 'Brasil A', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (7, 'La Liga', 1);
INSERT INTO ligas_tmp (id, nombre, activo) VALUES (8, 'Esports', 1);

-- Tabla: notificaciones
DROP TABLE IF EXISTS notificaciones;
CREATE TABLE notificaciones (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  pedido_id INTEGER REFERENCES pedidos(id) ON DELETE SET NULL,
  tipo TEXT NOT NULL CHECK (tipo IN ('confirmacion','cambio_estado','respuesta_soporte')),
  asunto TEXT NOT NULL,
  mensaje TEXT NOT NULL,
  leida INTEGER NOT NULL DEFAULT 0,
  fecha TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
, consulta_id INTEGER REFERENCES consultas(id) ON DELETE CASCADE);

INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (1, 1, 1, 'confirmacion', 'Confirmación de tu pedido SV-20261126-5EB759', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-5EB759</strong> fue confirmado por un total de $1,897.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-11-26 16:48:13', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (2, 1, 1, 'cambio_estado', 'Actualización de tu pedido SV-20261126-5EB759', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-5EB759</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>SVTEST987654</strong>.</p>', 1, '2026-11-26 16:48:43', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (3, 1, NULL, 'respuesta_soporte', 'Respuesta a tu consulta C-20261126-67007E', '<p>Hola Cliente Demo:</p><p>Tu consulta <strong>C-20261126-67007E</strong> fue respondida:</p><p>Tu pedido sale hoy mismo.</p>', 1, '2026-11-26 16:48:44', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (4, 1, 2, 'cambio_estado', 'Pedido rechazado SV-20261126-29565B', '<p>Hola Cliente Demo:</p><p>El pago de tu pedido <strong>SV-20261126-29565B</strong> fue rechazado. Tu carrito se conserva para que puedas intentarlo de nuevo.</p>', 1, '2026-11-26 16:49:19', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (5, 1, 3, 'cambio_estado', 'Pedido rechazado SV-20261126-14A8F0', '<p>Hola Cliente Demo:</p><p>El pago de tu pedido <strong>SV-20261126-14A8F0</strong> fue rechazado. Tu carrito se conserva para que puedas intentarlo de nuevo.</p>', 1, '2026-11-26 16:51:45', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (6, 1, 4, 'confirmacion', 'Confirmación de tu pedido SV-20261126-A36CE4', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-A36CE4</strong> fue confirmado por un total de $2,796.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-11-26 17:30:03', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (7, 1, 5, 'confirmacion', 'Confirmación de tu pedido SV-20261126-453302', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-453302</strong> fue confirmado por un total de $998.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-11-27 02:16:33', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (8, 1, 5, 'respuesta_soporte', 'Respuesta a tu consulta C-20261126-098766', '<p>Hola Cliente Demo:</p><p>Tu consulta <strong>C-20261126-098766</strong> fue respondida:</p><p>no te va a llegar ni verga</p>', 1, '2026-11-27 02:17:48', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (9, 1, 6, 'confirmacion', 'Confirmación de tu pedido SV-20261126-64EBAC', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-64EBAC</strong> fue confirmado por un total de $3,096.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-11-27 05:18:31', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (10, 1, 6, 'cambio_estado', 'Actualización de tu pedido SV-20261126-64EBAC', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-64EBAC</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>546654</strong>.</p>', 1, '2026-11-27 05:20:02', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (11, 1, 4, 'cambio_estado', 'Actualización de tu pedido SV-20261126-A36CE4', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-A36CE4</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>324324</strong>.</p>', 1, '2026-11-30 18:07:59', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (12, 1, 5, 'cambio_estado', 'Actualización de tu pedido SV-20261126-453302', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-453302</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>2332</strong>.</p>', 1, '2026-11-30 18:08:15', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (13, 1, 1, 'cambio_estado', 'Actualización de tu pedido SV-20261126-5EB759', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-5EB759</strong> ahora está <strong>entregado</strong>.</p><p>Número de guía: <strong>SVTEST987654</strong>.</p>', 1, '2026-11-30 18:08:18', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (14, 1, 4, 'cambio_estado', 'Actualización de tu pedido SV-20261126-A36CE4', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-A36CE4</strong> ahora está <strong>entregado</strong>.</p><p>Número de guía: <strong>324324</strong>.</p>', 1, '2026-11-30 18:08:21', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (15, 1, 5, 'cambio_estado', 'Actualización de tu pedido SV-20261126-453302', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-453302</strong> ahora está <strong>entregado</strong>.</p><p>Número de guía: <strong>2332</strong>.</p>', 1, '2026-11-30 18:08:23', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (16, 1, 6, 'cambio_estado', 'Actualización de tu pedido SV-20261126-64EBAC', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261126-64EBAC</strong> ahora está <strong>en preparacion</strong>.</p><p>Número de guía: <strong>546654</strong>.</p>', 1, '2026-11-30 18:08:26', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (17, 1, 7, 'confirmacion', 'Confirmación de tu pedido SV-20261130-45A4A0', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261130-45A4A0</strong> fue confirmado por un total de $948.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-12-01 05:43:11', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (18, 1, 8, 'confirmacion', 'Confirmación de tu pedido SV-20261201-66E17F', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261201-66E17F</strong> fue confirmado por un total de $1,048.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-12-01 15:29:45', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (19, 1, 9, 'confirmacion', 'Confirmación de tu pedido SV-20261201-945892', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261201-945892</strong> fue confirmado por un total de $998.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-12-01 16:58:23', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (20, 1, 10, 'confirmacion', 'Confirmación de tu pedido SV-20261203-0BC397', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-0BC397</strong> fue confirmado por un total de $998.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-12-03 08:08:16', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (21, 1, 11, 'confirmacion', 'Confirmación de tu pedido SV-20261203-419E2F', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-419E2F</strong> fue confirmado por un total de $1,098.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 1, '2026-12-03 08:11:14', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (22, 1, 11, 'cambio_estado', 'Actualización de tu pedido SV-20261203-419E2F', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-419E2F</strong> ahora está <strong>en preparacion</strong>.</p><p>Número de guía: <strong>324324</strong>.</p>', 1, '2026-12-03 15:47:34', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (23, 1, 11, 'cambio_estado', 'Actualización de tu pedido SV-20261203-419E2F', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-419E2F</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>324324</strong>.</p>', 1, '2026-12-03 15:47:40', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (24, 1, 11, 'cambio_estado', 'Actualización de tu pedido SV-20261203-419E2F', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-419E2F</strong> ahora está <strong>entregado</strong>.</p><p>Número de guía: <strong>324324</strong>.</p>', 1, '2026-12-03 15:47:45', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (25, 1, 5, 'respuesta_soporte', 'Respuesta a tu consulta C-20261126-098766', '<p>Hola Cliente Demo:</p><p>Tu consulta <strong>C-20261126-098766</strong> fue respondida:</p><p>wefew</p>', 1, '2026-12-03 16:02:20', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (26, 1, 11, 'respuesta_soporte', 'Respuesta a tu consulta C-20261203-CEB365', '<p>Hola Cliente Demo:</p><p>Tu consulta <strong>C-20261203-CEB365</strong> fue respondida:</p><p>nonono</p>', 1, '2026-12-03 16:12:14', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (27, 1, 10, 'cambio_estado', 'Actualización de tu pedido SV-20261203-0BC397', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-0BC397</strong> ahora está <strong>en preparacion</strong>.</p><p>Número de guía: <strong>6256654665</strong>.</p>', 1, '2026-12-03 16:13:14', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (28, 1, 10, 'cambio_estado', 'Actualización de tu pedido SV-20261203-0BC397', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-0BC397</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>6256654665</strong>.</p>', 1, '2026-12-03 16:13:24', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (29, 1, 10, 'cambio_estado', 'Actualización de tu pedido SV-20261203-0BC397', '<p>Hola Cliente Demo:</p><p>Tu pedido <strong>SV-20261203-0BC397</strong> ahora está <strong>entregado</strong>.</p><p>Número de guía: <strong>6256654665</strong>.</p>', 1, '2026-12-03 16:13:32', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (30, 6, 12, 'confirmacion', 'Confirmación de tu pedido SV-20261203-021619', '<p>Hola Leo Sanchez:</p><p>Tu pedido <strong>SV-20261203-021619</strong> fue confirmado por un total de $998.00 MXN (envío: $99.00 MXN). Revisa el seguimiento en tu cuenta.</p>', 0, '2026-12-03 18:04:17', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (31, 6, 12, 'cambio_estado', 'Actualización de tu pedido SV-20261203-021619', '<p>Hola Leo Sanchez:</p><p>Tu pedido <strong>SV-20261203-021619</strong> ahora está <strong>en preparacion</strong>.</p><p>Número de guía: <strong>6767676767</strong>.</p>', 0, '2026-12-03 18:06:14', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (32, 6, 12, 'cambio_estado', 'Actualización de tu pedido SV-20261203-021619', '<p>Hola Leo Sanchez:</p><p>Tu pedido <strong>SV-20261203-021619</strong> ahora está <strong>enviado</strong>.</p><p>Número de guía: <strong>6767676767</strong>.</p>', 0, '2026-12-03 18:18:33', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (33, 1, NULL, 'respuesta_soporte', 'Respuesta a tu consulta C-20261204-A3D8DE', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Respuesta de Soporte</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Soporte</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Respuesta a tu Consulta</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente Demo,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Ticket #C-20261204-A3D8DE</p><p style="font-size:14px;font-weight:700;color:#F6F8FC;margin:0;font-family:''Commissioner'',Arial,sans-serif">—</p></div><div style="background-color:#111726;border-left:4px solid #C8FF3D;border-radius:4px;padding:20px;margin:24px 0"><p style="font-size:14px;line-height:1.6;margin:0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">pronto</p><p style="font-size:12px;margin:12px 0 0 0;color:#A4ABBF;text-align:right;font-family:''Commissioner'',Arial,sans-serif">— Soporte Demo</p></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Si tienes más preguntas o necesitas más ayuda, no dudes en responder a este correo.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 1, '2026-12-04 08:06:32', 4);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (34, 1, NULL, 'respuesta_soporte', 'Respuesta a tu consulta C-20261204-A3D8DE', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Respuesta de Soporte</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Soporte</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Respuesta a tu Consulta</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente Demo,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Ticket #C-20261204-A3D8DE</p><p style="font-size:14px;font-weight:700;color:#F6F8FC;margin:0;font-family:''Commissioner'',Arial,sans-serif">—</p></div><div style="background-color:#111726;border-left:4px solid #C8FF3D;border-radius:4px;padding:20px;margin:24px 0"><p style="font-size:14px;line-height:1.6;margin:0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">pronto</p><p style="font-size:12px;margin:12px 0 0 0;color:#A4ABBF;text-align:right;font-family:''Commissioner'',Arial,sans-serif">— Soporte Demo</p></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Si tienes más preguntas o necesitas más ayuda, no dudes en responder a este correo.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 1, '2026-12-04 08:06:43', 4);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (35, 1, NULL, 'respuesta_soporte', 'Respuesta a tu consulta C-20261204-A3D8DE', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Respuesta de Soporte</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Soporte</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Respuesta a tu Consulta</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente Demo,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Ticket #C-20261204-A3D8DE</p><p style="font-size:14px;font-weight:700;color:#F6F8FC;margin:0;font-family:''Commissioner'',Arial,sans-serif">cuando llegara mi pedido?</p></div><div style="background-color:#111726;border-left:4px solid #C8FF3D;border-radius:4px;padding:20px;margin:24px 0"><p style="font-size:14px;line-height:1.6;margin:0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">pronto</p><p style="font-size:12px;margin:12px 0 0 0;color:#A4ABBF;text-align:right;font-family:''Commissioner'',Arial,sans-serif">— Soporte Demo</p></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Si tienes más preguntas o necesitas más ayuda, no dudes en responder a este correo.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 1, '2026-12-04 08:08:38', 4);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (36, 1, 15, 'confirmacion', 'Confirmación de tu pedido SV-20261204-F4B93F', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente Demo,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta Santos Laguna Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$899.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$899.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$998.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:39:42', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (37, 6, 16, 'confirmacion', 'Confirmación de tu pedido SV-20261204-95249A', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Leviatán Esports</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$948.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:40:52', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (38, 6, 17, 'confirmacion', 'Confirmación de tu pedido SV-20261204-1197C2', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta Bayern Múnich Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$999.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$999.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$1,098.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:55:02', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (39, 6, 18, 'confirmacion', 'Confirmación de tu pedido SV-20261204-BD6A7C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta América Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$899.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$899.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$998.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:56:15', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (40, 6, 18, 'cambio_estado', 'Actualización de tu pedido SV-20261204-BD6A7C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:57:52', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (41, 6, 18, 'cambio_estado', 'Actualización de tu pedido SV-20261204-BD6A7C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:58:36', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (42, 6, 18, 'cambio_estado', 'Tu número de guía: TRACK-20261204-88HYBYDF', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-BD6A7C</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">TRACK-20261204-88HYBYDF</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word"> , , </td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 08:58:38', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (43, 6, 18, 'cambio_estado', 'Actualización de tu pedido SV-20261204-BD6A7C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:03:15', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (44, 6, 18, 'cambio_estado', 'Tu número de guía: 6767676764', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-BD6A7C</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">6767676764</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word">Corfu 417, Valles del Nazas, Torreon</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:03:18', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (45, 6, 17, 'cambio_estado', 'Actualización de tu pedido SV-20261204-1197C2', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:03:35', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (46, 6, 17, 'cambio_estado', 'Actualización de tu pedido SV-20261204-1197C2', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:03:59', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (47, 6, 17, 'cambio_estado', 'Tu número de guía: 6256654665', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-1197C2</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">6256654665</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word">Corfu 417, Valles del Nazas, Torreon</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:04:01', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (48, 6, 17, 'cambio_estado', 'Actualización de tu pedido SV-20261204-1197C2', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:04:36', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (49, 6, 16, 'cambio_estado', 'Actualización de tu pedido SV-20261204-95249A', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:05:36', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (50, 6, 16, 'cambio_estado', 'Actualización de tu pedido SV-20261204-95249A', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:06:05', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (51, 6, 16, 'cambio_estado', 'Tu número de guía: 1234567899', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-95249A</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">1234567899</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word">Corfu 417, Valles del Nazas, Torreon</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:06:07', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (52, 6, 18, 'cambio_estado', 'Actualización de tu pedido SV-20261204-BD6A7C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:09:05', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (53, 6, 18, 'cambio_estado', 'Tu número de guía: 6767676764', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-BD6A7C</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">6767676764</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word">Corfu 417, Valles del Nazas, Torreon</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:09:08', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (54, 6, 19, 'confirmacion', 'Confirmación de tu pedido SV-20261204-47940D', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta Barcelona Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$949.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$949.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$1,048.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:10:45', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (55, 6, 20, 'confirmacion', 'Confirmación de tu pedido SV-20261204-F6D1FC', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta América Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$899.00 MXN</td></tr><tr style="background-color:#141B2A"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta Stuttgart Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$999.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$1,898.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$1,997.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:14:37', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (56, 6, 21, 'confirmacion', 'Confirmación de tu pedido SV-20261204-6FCF1C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Pedido</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">—</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta PSG Local</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$949.00 MXN</td></tr><tr style="background-color:#141B2A"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta Manchester City Visitante</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$999.00 MXN</td></tr><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Camiseta AC Milan Visitante</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$949.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$2,897.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$2,996.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:16:53', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (57, 6, 21, 'cambio_estado', 'Actualización de tu pedido SV-20261204-6FCF1C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:18:26', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (58, 6, 21, 'cambio_estado', 'Actualización de tu pedido SV-20261204-6FCF1C', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Cliente,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #—</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Procesando</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido actualizado.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:18:43', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (59, 6, 21, 'cambio_estado', 'Tu número de guía: 4984894994', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-6FCF1C</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">4984894994</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word">Corfu 417, Valles del Nazas, Torreon</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:18:45', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (60, 6, 20, 'cambio_estado', 'Actualización de tu pedido SV-20261204-F6D1FC', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-F6D1FC</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#394D00;border-left:4px solid #C8FF3D;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:#F6F8FC;margin:0 0 8px 0;font-family:''Commissioner'',Arial,sans-serif">📦 Empacando tu pedido</p><p style="font-size:13px;color:#A4ABBF;margin:0;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">Estamos preparando cuidadosamente tus artículos. Pronto recibirás el número de rastreo.</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido está siendo empacado cuidadosamente en nuestro almacén. Pronto recibirás el número de rastreo.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:25:32', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (61, 6, 20, 'cambio_estado', 'Actualización de tu pedido SV-20261204-F6D1FC', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-F6D1FC</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:20px;margin:16px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu número de rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">12345-TEST-67890</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido está en camino hacia ti. Número de rastreo: 12345-TEST-67890</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:25:33', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (62, 6, 20, 'cambio_estado', 'Actualización de tu pedido SV-20261204-F6D1FC', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-F6D1FC</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#394D00;border-left:4px solid #C8FF3D;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:#F6F8FC;margin:0 0 8px 0;font-family:''Commissioner'',Arial,sans-serif">📦 Empacando tu pedido</p><p style="font-size:13px;color:#A4ABBF;margin:0;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">Estamos preparando cuidadosamente tus artículos. Pronto recibirás el número de rastreo.</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido está siendo empacado cuidadosamente en nuestro almacén. Pronto recibirás el número de rastreo.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:25:41', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (63, 6, 20, 'cambio_estado', 'Actualización de tu pedido SV-20261204-F6D1FC', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-F6D1FC</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:20px;margin:16px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu número de rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">12345-TEST-67890</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido está en camino hacia ti. Número de rastreo: 12345-TEST-67890</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:25:42', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (64, 6, 20, 'cambio_estado', 'Actualización de tu pedido SV-20261204-F6D1FC', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-F6D1FC</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#A3D700;border-left:4px solid #A3D700;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:#F6F8FC;margin:0 0 8px 0;font-family:''Commissioner'',Arial,sans-serif">✓ Entregado</p><p style="font-size:13px;color:#A4ABBF;margin:0;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">¡Tu pedido ha llegado! Gracias por tu compra en SportVibes.</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido entregado. Gracias por tu compra en SportVibes.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:25:44', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (65, 6, 22, 'confirmacion', 'Confirmación de tu pedido SV-20261204-4A98F1', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#—</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Guía</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">Pendiente por asignar</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Gen.G Esports</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr><tr style="background-color:#141B2A"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Leviatán Esports</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Faze Clan</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$2,547.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$2,646.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:30:29', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (66, 6, 23, 'confirmacion', 'Confirmación de tu pedido SV-20261204-804BA1', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Confirmación de Pedido</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Confirmación de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">¡Gracias por tu compra!</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-804BA1</strong> ha sido confirmado y está siendo procesado.</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Guía</p><p style="font-size:24px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace">Pendiente por asignar</p></div><p style="font-size:14px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Resumen:</strong></p><table style="width:100%;border-collapse:collapse;margin:0 0 24px 0"><thead><tr style="background-color:#111726"><th style="padding:12px;text-align:left;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Producto</th><th style="padding:12px;text-align:center;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Cantidad</th><th style="padding:12px;text-align:right;font-size:12px;font-weight:700;color:#F6F8FC;text-transform:uppercase;letter-spacing:0.5px;border-bottom:2px solid #293040;font-family:''Barlow Condensed'',Arial,sans-serif">Precio</th></tr></thead><tbody><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Gen.G Esports</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr><tr style="background-color:#141B2A"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Leviatán Esports</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr><tr style="background-color:#111726"><td style="padding:12px;border-bottom:1px solid #293040;text-align:left;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Jersey Faze Clan</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:center;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">1</td><td style="padding:12px;border-bottom:1px solid #293040;text-align:right;font-size:15px;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$849.00 MXN</td></tr></tbody></table><div style="border-top:1px solid #293040;padding-top:16px;margin-top:16px;background-color:#141B2A"><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Subtotal:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$2,547.00 MXN</td></tr><tr><td style="padding:12px 0;text-align:left;font-size:15px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Envío:</td><td style="padding:12px 0;text-align:right;font-size:15px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">$99.00 MXN</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:16px;font-weight:700;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Total:</td><td style="padding:12px 0;text-align:right;font-size:16px;font-weight:700;color:#C8FF3D;font-family:''Commissioner'',Arial,sans-serif">$2,646.00 MXN</td></tr></table></div><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif"><strong>Dirección de entrega:</strong><br>Corfu 417, Valles del Nazas, 27083, Torreon, Coahuila</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Seguiremos el estado de tu pedido y te notificaremos cuando esté listo para enviar.</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:36:28', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (67, 6, 23, 'cambio_estado', 'Actualización de tu pedido SV-20261204-804BA1', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-804BA1</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#394D00;border-left:4px solid #C8FF3D;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:#F6F8FC;margin:0 0 8px 0;font-family:''Commissioner'',Arial,sans-serif">📦 Empacando tu pedido</p><p style="font-size:13px;color:#A4ABBF;margin:0;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">Estamos preparando cuidadosamente tus artículos. Pronto recibirás el número de rastreo.</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido está siendo empacado cuidadosamente en nuestro almacén. Pronto recibirás el número de rastreo.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:38:48', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (68, 6, 23, 'cambio_estado', 'Actualización de tu pedido SV-20261204-804BA1', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-804BA1</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#293040;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#293040;border:2px solid #293040;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#A4ABBF;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#A4ABBF;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:20px;margin:16px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 8px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu número de rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">9887978979</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido está en camino hacia ti. Número de rastreo: 9887978979</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:39:55', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (69, 6, 23, 'cambio_estado', 'Tu número de guía: 9887978979', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Guía de Envío</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Tu paquete está en camino</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Guía de Envío</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido <strong>#SV-20261204-804BA1</strong> ha sido entregado a En proceso y está en camino hacia ti.</p><div style="background-color:#111726;border:2px solid #C8FF3D;border-radius:12px;padding:24px;margin:24px 0;text-align:center"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Número de Rastreo</p><p style="font-size:28px;font-weight:700;color:#C8FF3D;margin:0;font-family:''Courier New'',monospace;letter-spacing:2px">9887978979</p><p style="font-size:12px;color:#A4ABBF;margin:12px 0 0 0;font-family:''Commissioner'',Arial,sans-serif">En proceso</p></div><div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:14px;font-weight:700;margin:0 0 12px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Detalles de Envío</p><table style="width:100%;border-collapse:collapse"><tr><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Paquetería:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">En proceso</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Entrega estimada:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Próximos días</td></tr><tr style="border-top:1px solid #293040"><td style="padding:12px 0;text-align:left;font-size:14px;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Dirección:</td><td style="padding:12px 0;text-align:right;font-size:14px;font-weight:600;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif;word-break:break-word">Corfu 417, Valles del Nazas, Torreon</td></tr></table></div><div style="text-align:center;margin:24px 0"><a href="http://127.0.0.1:8000/pedidos" style="display:inline-block;background-color:#C8FF3D;color:#151F00;padding:12px 32px;border-radius:12px;text-decoration:none;font-weight:700;font-size:16px;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Rastrear envío</a></div></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:39:56', NULL);
INSERT INTO notificaciones (id, usuario_id, pedido_id, tipo, asunto, mensaje, leida, fecha, consulta_id) VALUES (70, 6, 23, 'cambio_estado', 'Actualización de tu pedido SV-20261204-804BA1', '<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Actualización de Estado</title>
</head>
<body style="margin:0;padding:0;background-color:#0B0E16;font-family:''Commissioner'',Arial,sans-serif;-webkit-font-smoothing:antialiased">
  <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
    <tr>
      <td style="padding:0;background-color:#0B0E16">
        <!-- Outer container -->
        <table style="width:100%;max-width:600px;margin:0 auto;border-collapse:collapse">
          <!-- Header Row with Brand -->
          <tr>
            <td style="background-color:#111726;padding:24px;text-align:center;border:1px solid #293040;border-radius:12px;margin:16px;border-collapse:collapse">
              <table style="width:100%;border-collapse:collapse;margin:0;padding:0">
                <tr>
                  <td style="text-align:center;padding:0"><div style="display:inline-block"><div style="width:10px;height:24px;background-color:#C8FF3D;border-radius:3px;display:inline-block;margin-right:8px;vertical-align:middle"></div><span style="font-family:''Barlow Condensed'',Arial,sans-serif;font-size:24px;font-weight:700;color:#F6F8FC;text-transform:uppercase;vertical-align:middle">SportVibes</span></div></td>
                </tr>
              </table>
              <p style="margin:4px 0 0 0;font-size:12px;color:#A4ABBF;text-transform:uppercase;letter-spacing:0.5px;font-family:''Barlow Condensed'',Arial,sans-serif">Tu tienda de deportes en línea</p>
            </td>
          </tr>

          <!-- Body Row with Content Card -->
          <tr>
            <td style="padding:32px 24px;background-color:#0B0E16;border-collapse:collapse">
              <div style="background-color:#141B2A;border:1px solid #293040;border-radius:12px;padding:32px;margin:0">
                <div style="color:#F6F8FC"><p style="font-size:12px;color:#C8FF3D;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Estado de pedido</p><h1 style="font-size:28px;font-weight:700;margin:0 0 24px 0;color:#F6F8FC;font-family:''Barlow Condensed'',Arial,sans-serif;text-transform:uppercase">Actualización de tu Pedido</h1><p style="font-size:15px;line-height:1.6;margin:0 0 24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif">Hola Leo Sanchez,</p><div style="background-color:#111726;border:1px solid #293040;border-radius:12px;padding:20px;margin:24px 0"><p style="font-size:12px;color:#A4ABBF;margin:0 0 12px 0;text-transform:uppercase;letter-spacing:0.5px;font-weight:700;font-family:''Barlow Condensed'',Arial,sans-serif">Pedido #SV-20261204-804BA1</p><table style="width:100%;border-collapse:collapse;margin:24px 0"><tr><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">1</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">En Preparación</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">2</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Enviado</p></td><td style="vertical-align:middle;padding:0 8px"><div style="height:3px;background-color:#C8FF3D;width:100%"></div></td><td style="text-align:center;padding:0"><div style="width:40px;height:40px;border-radius:50%;background-color:#C8FF3D;border:2px solid #C8FF3D;display:inline-flex;align-items:center;justify-content:center;margin:0 auto"><span style="color:#151F00;font-weight:700;font-size:16px;font-family:''Commissioner'',Arial,sans-serif">3</span></div><p style="font-size:12px;color:#F6F8FC;margin:8px 0 0 0;font-weight:600;text-transform:uppercase;font-family:''Barlow Condensed'',Arial,sans-serif">Entregado</p></td></tr></table></div><div style="background-color:#A3D700;border-left:4px solid #A3D700;border-radius:4px;padding:16px;margin:16px 0;text-align:center"><p style="font-size:14px;font-weight:600;color:#F6F8FC;margin:0 0 8px 0;font-family:''Commissioner'',Arial,sans-serif">✓ Entregado</p><p style="font-size:13px;color:#A4ABBF;margin:0;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">¡Tu pedido ha llegado! Gracias por tu compra en SportVibes.</p></div><p style="font-size:15px;line-height:1.6;margin:24px 0;color:#F6F8FC;font-family:''Commissioner'',Arial,sans-serif">Tu pedido ha sido entregado. Gracias por tu compra en SportVibes.</p><p style="font-size:14px;line-height:1.6;margin:24px 0;color:#A4ABBF;font-family:''Commissioner'',Arial,sans-serif"><strong>Fecha:</strong> 04/12/2026</p></div>
              </div>
            </td>
          </tr>

          <!-- Footer Row -->
          <tr>
            <td style="background-color:#0B0E16;padding:24px;text-align:center;border-collapse:collapse">
              <p style="margin:0;font-size:12px;color:#A4ABBF;line-height:1.5;font-family:''Commissioner'',Arial,sans-serif">SportVibes · Jerseys oficiales de fútbol y Esports</p>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>', 0, '2026-12-04 09:40:22', NULL);

-- Tabla: pagos
DROP TABLE IF EXISTS pagos;
CREATE TABLE pagos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  pedido_id INTEGER NOT NULL UNIQUE REFERENCES pedidos(id) ON DELETE CASCADE,
  pasarela TEXT NOT NULL,
  referencia TEXT,
  monto REAL NOT NULL,
  estado TEXT NOT NULL CHECK (estado IN ('aprobado','rechazado','pendiente')),
  fecha TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (1, 1, 'simulada', 'MOCK-E417702E71D3', 1897, 'aprobado', '2026-11-26 16:48:13');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (2, 2, 'simulada', 'MOCK-9917372286D4', 998, 'rechazado', '2026-11-26 16:49:19');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (3, 3, 'simulada', 'MOCK-BD201D009739', 1897, 'rechazado', '2026-11-26 16:51:45');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (4, 4, 'simulada', 'MOCK-16B496DED8B6', 2796, 'aprobado', '2026-11-26 17:30:03');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (5, 5, 'simulada', 'MOCK-A72562502000', 998, 'aprobado', '2026-11-27 02:16:33');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (6, 6, 'simulada', 'MOCK-CA0CA9DFBF61', 3096, 'aprobado', '2026-11-27 05:18:31');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (7, 7, 'simulada', 'MOCK-117EF5EB9B60', 948, 'aprobado', '2026-12-01 05:43:11');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (8, 8, 'simulada', 'MOCK-6B66429F82FB', 1048, 'aprobado', '2026-12-01 15:29:45');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (9, 9, 'simulada', 'MOCK-405A766B44E9', 998, 'aprobado', '2026-12-01 16:58:23');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (10, 10, 'simulada', 'MOCK-8CD534CB111D', 998, 'aprobado', '2026-12-03 08:08:16');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (11, 11, 'simulada', 'MOCK-BFFE88F0A5EF', 1098, 'aprobado', '2026-12-03 08:11:14');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (12, 12, 'simulada', 'MOCK-73662B86E721', 998, 'aprobado', '2026-12-03 18:04:17');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (13, 13, 'simulada', 'MOCK-A9F5A83F4B50', 998, 'aprobado', '2026-12-04 08:37:47');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (14, 14, 'simulada', 'MOCK-FF8977465FB4', 998, 'aprobado', '2026-12-04 08:38:18');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (15, 15, 'simulada', 'MOCK-2672A6A76741', 998, 'aprobado', '2026-12-04 08:39:42');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (16, 16, 'simulada', 'MOCK-0400634D0775', 948, 'aprobado', '2026-12-04 08:40:52');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (17, 17, 'simulada', 'MOCK-578B8AC667F5', 1098, 'aprobado', '2026-12-04 08:55:02');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (18, 18, 'simulada', 'MOCK-0BC3BD18B445', 998, 'aprobado', '2026-12-04 08:56:15');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (19, 19, 'simulada', 'MOCK-FE3668ACEA1F', 1048, 'aprobado', '2026-12-04 09:10:45');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (20, 20, 'simulada', 'MOCK-74EFF2A969C6', 1997, 'aprobado', '2026-12-04 09:14:37');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (21, 21, 'simulada', 'MOCK-9B8DE57A2F95', 2996, 'aprobado', '2026-12-04 09:16:53');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (22, 22, 'simulada', 'MOCK-B00CDC4D3E2F', 2646, 'aprobado', '2026-12-04 09:30:29');
INSERT INTO pagos (id, pedido_id, pasarela, referencia, monto, estado, fecha) VALUES (23, 23, 'simulada', 'MOCK-4F253F2C1C0B', 2646, 'aprobado', '2026-12-04 09:36:28');

-- Tabla: pedido_detalle
DROP TABLE IF EXISTS pedido_detalle;
CREATE TABLE pedido_detalle (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          pedido_id INTEGER NOT NULL REFERENCES pedidos(id) ON DELETE CASCADE,
          producto_id INTEGER NOT NULL REFERENCES productos(id),
          talla_id INTEGER NOT NULL REFERENCES tallas(id),
          cantidad INTEGER NOT NULL,
          precio_unitario REAL NOT NULL,
          nombre_personalizado TEXT,
          dorsal INTEGER,
          fuente_personalizada TEXT
        );

INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (1, 1, 1, 2, 2, 899, 'LEO', 10, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (2, 2, 2, 1, 1, 899, 'LEO', 9, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (3, 3, 2, 1, 2, 899, 'LEO', 9, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (4, 4, 1, 1, 1, 899, 'LEO', 10, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (5, 4, 2, 1, 2, 899, 'LEO', 9, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (6, 5, 2, 2, 1, 899, 'ROBE', 5, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (7, 6, 3, 2, 3, 999, 'Moni', 6, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (8, 7, 9, 2, 1, 849, 'ijoij', 99, 'Oswald');
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (9, 8, 22, 1, 1, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (10, 9, 2, 1, 1, 899, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (11, 10, 2, 2, 1, 899, 'ewfw', 33, 'Barlow Condensed');
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (12, 11, 4, 1, 1, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (13, 12, 1, 1, 1, 899, 'LEO', 9, 'Anton');
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (14, 16, 3, 1, 2, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (15, 16, 5, 5, 1, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (16, 16, 4, 5, 2, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (17, 17, 2, 1, 1, 899, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (18, 17, 1, 3, 3, 899, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (19, 17, 4, 5, 1, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (20, 18, 5, 5, 1, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (21, 19, 2, 1, 1, 899, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (22, 20, 5, 3, 1, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (23, 20, 2, 1, 2, 899, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (24, 21, 6, 2, 3, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (25, 21, 5, 2, 3, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (26, 21, 3, 5, 3, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (27, 22, 6, 4, 2, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (28, 23, 2, 1, 1, 899, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (29, 23, 5, 2, 2, 949, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (30, 15, 8, 5, 1, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (31, 14, 8, 5, 1, 999, NULL, NULL, NULL);
INSERT INTO pedido_detalle (id, pedido_id, producto_id, talla_id, cantidad, precio_unitario, nombre_personalizado, dorsal, fuente_personalizada) VALUES (32, 13, 3, 4, 1, 999, NULL, NULL, NULL);

-- Tabla: pedidos
DROP TABLE IF EXISTS pedidos;
CREATE TABLE pedidos (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  numero_pedido TEXT NOT NULL UNIQUE,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id),
  direccion_id INTEGER NOT NULL REFERENCES direcciones(id),
  estado TEXT NOT NULL DEFAULT 'pendiente'
    CHECK (estado IN ('pendiente','pagado','en_preparacion','enviado','entregado','cancelado')),
  total REAL NOT NULL DEFAULT 0,
  subtotal REAL NOT NULL DEFAULT 0,
  envio REAL NOT NULL DEFAULT 0,
  fecha_pedido TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP,
  fecha_pago TEXT,
  numero_guia TEXT
);

INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (1, 'SV-20261126-5EB759', 1, 1, 'entregado', 1897, 1798, 99, '2026-11-26 16:48:13', '2026-11-26 16:48:13', 'SVTEST987654');
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (2, 'SV-20261126-29565B', 1, 1, 'cancelado', 998, 899, 99, '2026-11-26 16:49:19', NULL, NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (3, 'SV-20261126-14A8F0', 1, 1, 'cancelado', 1897, 1798, 99, '2026-11-26 16:51:45', NULL, NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (4, 'SV-20261126-A36CE4', 1, 1, 'entregado', 2796, 2697, 99, '2026-11-26 17:30:03', '2026-11-26 17:30:03', 324324);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (5, 'SV-20261126-453302', 1, 1, 'entregado', 998, 899, 99, '2026-11-27 02:16:33', '2026-11-27 02:16:33', 2332);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (6, 'SV-20261126-64EBAC', 1, 1, 'en_preparacion', 3096, 2997, 99, '2026-11-27 05:18:31', '2026-11-27 05:18:31', 546654);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (7, 'SV-20261130-45A4A0', 1, 1, 'pagado', 948, 849, 99, '2026-12-01 05:43:11', '2026-12-01 05:43:11', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (8, 'SV-20261201-66E17F', 1, 1, 'pagado', 1048, 949, 99, '2026-12-01 15:29:45', '2026-12-01 15:29:45', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (9, 'SV-20261201-945892', 1, 1, 'pagado', 998, 899, 99, '2026-12-01 16:58:23', '2026-12-01 16:58:23', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (10, 'SV-20261203-0BC397', 1, 1, 'entregado', 998, 899, 99, '2026-12-03 08:08:16', '2026-12-03 08:08:16', 6256654665);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (11, 'SV-20261203-419E2F', 1, 1, 'entregado', 1098, 999, 99, '2026-12-03 08:11:14', '2026-12-03 08:11:14', 324324);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (12, 'SV-20261203-021619', 6, 2, 'enviado', 998, 899, 99, '2026-12-03 18:04:17', '2026-12-03 18:04:17', 6767676767);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (13, 'SV-20261204-B97EA1', 1, 3, 'pagado', 998, 899, 99, '2026-12-04 08:37:47', '2026-12-04 08:37:47', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (14, 'SV-20261204-8D4D90', 1, 3, 'pagado', 998, 899, 99, '2026-12-04 08:38:18', '2026-12-04 08:38:18', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (15, 'SV-20261204-F4B93F', 1, 3, 'pagado', 998, 899, 99, '2026-12-04 08:39:42', '2026-12-04 08:39:42', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (16, 'SV-20261204-95249A', 6, 2, 'enviado', 948, 849, 99, '2026-12-04 08:40:52', '2026-12-04 08:40:52', 1234567899);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (17, 'SV-20261204-1197C2', 6, 2, 'entregado', 1098, 999, 99, '2026-12-04 08:55:02', '2026-12-04 08:55:02', 6256654665);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (18, 'SV-20261204-BD6A7C', 6, 2, 'enviado', 998, 899, 99, '2026-12-04 08:56:15', '2026-12-04 08:56:15', 6767676764);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (19, 'SV-20261204-47940D', 6, 2, 'pagado', 1048, 949, 99, '2026-12-04 09:10:45', '2026-12-04 09:10:45', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (20, 'SV-20261204-F6D1FC', 6, 2, 'entregado', 1997, 1898, 99, '2026-12-04 09:14:37', '2026-12-04 09:14:37', '12345-TEST-67890');
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (21, 'SV-20261204-6FCF1C', 6, 2, 'enviado', 2996, 2897, 99, '2026-12-04 09:16:53', '2026-12-04 09:16:53', 4984894994);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (22, 'SV-20261204-4A98F1', 6, 2, 'pagado', 2646, 2547, 99, '2026-12-04 09:30:29', '2026-12-04 09:30:29', NULL);
INSERT INTO pedidos (id, numero_pedido, usuario_id, direccion_id, estado, total, subtotal, envio, fecha_pedido, fecha_pago, numero_guia) VALUES (23, 'SV-20261204-804BA1', 6, 2, 'entregado', 2646, 2547, 99, '2026-12-04 09:36:28', '2026-12-04 09:36:28', 9887978979);

-- Tabla: productos
DROP TABLE IF EXISTS productos;
CREATE TABLE productos (
          id INTEGER PRIMARY KEY AUTOINCREMENT,
          codigo_barras TEXT NOT NULL UNIQUE,
          nombre TEXT NOT NULL,
          descripcion TEXT,
          precio REAL NOT NULL,
          costo REAL NOT NULL DEFAULT 0,
          liga_id INTEGER REFERENCES ligas(id) ON DELETE CASCADE,
          categoria_id INTEGER REFERENCES categorias(id) ON DELETE CASCADE,
          personalizable INTEGER NOT NULL DEFAULT 0,
          imagen TEXT,
          imagen_espalda TEXT,
          variante TEXT NOT NULL DEFAULT "local",
          activo INTEGER NOT NULL DEFAULT 1,
          fecha_alta TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
        );

INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (1, 'SV-LMX-001', 'Camiseta América Local', 'Jersey local del Club América, temporada 2026/27.', 899, 420, 1, 1, 1, 'camiseta-america-local.webp', 'espaldas/espalda-america-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (2, 'SV-LMX-002', 'Camiseta Cruz Azul Visitante', 'Jersey visitante de Cruz Azul, temporada 2026/27.', 899, 420, 1, 1, 1, 'camiseta-cruz-azul-visitante.webp', 'espaldas/espalda-cruz-azul-visitante.webp', 'visitante', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (3, 'SV-PL-001', 'Camiseta Liverpool Local', 'Jersey local del Liverpool FC, temporada 2026/27.', 999, 480, 2, 2, 1, 'camiseta-liverpool-local.webp', 'espaldas/espalda-liverpool-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (4, 'SV-BL-001', 'Camiseta Bayern Múnich Local', 'Jersey local del Bayern Múnich, temporada 2026/27.', 999, 480, 3, 3, 1, 'camiseta-bayern-munich-local.webp', 'espaldas/espalda-bayern-munich-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (5, 'SV-L1-001', 'Camiseta PSG Local', 'Jersey local del Paris Saint-Germain, temporada 2026/27.', 949, 450, 4, 4, 1, 'camiseta-psg-local.webp', 'espaldas/espalda-psg-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (6, 'SV-SA-001', 'Camiseta Inter de Milán Local', 'Jersey local del Inter de Milán, temporada 2026/27.', 949, 450, 5, 5, 1, 'camiseta-inter-local.webp', 'espaldas/espalda-inter-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (7, 'SV-BR-001', 'Camiseta Flamengo Local', 'Jersey local del Flamengo, temporada 2026.', 899, 420, 6, 6, 1, 'camiseta-flamengo-local.webp', 'espaldas/espalda-flamengo-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (8, 'SV-PL-002', 'Camiseta Aston Villa Local', 'Jersey local del Aston Villa, temporada 2026/27.', 999, 480, 2, 2, 1, 'camiseta-aston-villa-local.webp', 'espaldas/espalda-aston-villa-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (9, 'SV-ES-001', 'Jersey Gen.G Esports', 'Jersey única de Gen.G Esports, temporada 2026.', 849, 380, 8, 8, 1, 'camiseta-geng-esports.webp', 'espaldas/espalda-geng-esports.webp', 'unica', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (10, 'SV-ES-002', 'Jersey Leviatán Esports', 'Jersey única de Leviatán Esports, temporada 2026.', 849, 380, 8, 8, 1, 'camiseta-leviatan-esports.png', 'espaldas/espalda-leviatan-esports.webp', 'unica', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (11, 'SV-PL-003', 'Camiseta Manchester City Visitante', 'Jersey visitante del Manchester City, temporada 2026/27.', 999, 480, 2, 2, 1, 'camiseta-manchester-city-visitante.webp', 'espaldas/espalda-manchester-city-visitante.webp', 'visitante', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (12, 'SV-LMX-003', 'Camiseta Santos Laguna Local', 'Jersey local de Santos Laguna, temporada 2026/27.', 899, 420, 1, 1, 1, 'camiseta-santos-laguna-local.webp', 'espaldas/espalda-santos-laguna-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (13, 'SV-BL-002', 'Camiseta Borussia Dortmund Local', 'Jersey local del Borussia Dortmund, temporada 2026/27.', 999, 480, 3, 3, 1, 'camiseta-dortmund-local.webp', 'espaldas/espalda-dortmund-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (14, 'SV-BL-003', 'Camiseta Stuttgart Local', 'Jersey local del Stuttgart, temporada 2026/27.', 999, 480, 3, 3, 1, 'camiseta-stuttgart-local.png', 'espaldas/espalda-stuttgart-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (15, 'SV-L1-002', 'Camiseta RC Lens Local', 'Jersey local del RC Lens, temporada 2026/27.', 949, 450, 4, 4, 1, 'camiseta-lens-local.png', 'espaldas/espalda-lens-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (16, 'SV-L1-003', 'Camiseta Olympique Lyonnais Local', 'Jersey local del Olympique Lyonnais, temporada 2026/27.', 949, 450, 4, 4, 1, 'camiseta-lyon-local.webp', 'espaldas/espalda-lyon-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (17, 'SV-SA-002', 'Camiseta AC Milan Visitante', 'Jersey visitante del AC Milan, temporada 2026/27.', 949, 450, 5, 5, 1, 'camiseta-milan-visitante.webp', 'espaldas/espalda-milan-visitante.webp', 'visitante', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (18, 'SV-SA-003', 'Camiseta AS Roma Local', 'Jersey local de la AS Roma, temporada 2026/27.', 949, 450, 5, 5, 1, 'camiseta-roma-local.webp', 'espaldas/espalda-roma-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (19, 'SV-BR-002', 'Camiseta Fluminense Local', 'Jersey local del Fluminense, temporada 2026.', 899, 420, 6, 6, 1, 'camiseta-fluminense-local.webp', 'espaldas/espalda-fluminense-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (20, 'SV-BR-003', 'Camiseta Bahia Local', 'Jersey local del Bahia, temporada 2026.', 899, 420, 6, 6, 1, 'camiseta-bahia-local.webp', 'espaldas/espalda-bahia-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (21, 'SV-ES-003', 'Jersey Faze Clan', 'Jersey única de Faze Clan, temporada 2026.', 849, 380, 8, 8, 1, 'camiseta-faze-clan-esports.webp', 'espaldas/espalda-faze-clan-esports.webp', 'unica', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (22, 'SV-LL-001', 'Camiseta Barcelona Local', 'Jersey local del FC Barcelona, temporada 2026/27.', 949, 450, 7, 7, 1, 'camiseta-barcelona-local.png', 'espaldas/espalda-barcelona-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (23, 'SV-LL-002', 'Camiseta Betis Local', 'Jersey local del Real Betis, temporada 2026/27.', 949, 450, 7, 7, 1, 'camiseta-betis-local.webp', 'espaldas/espalda-betis-local.webp', 'local', 1, '2026-12-04 10:47:42');
INSERT INTO productos (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, imagen_espalda, variante, activo, fecha_alta) VALUES (24, 'SV-LL-003', 'Camiseta Real Madrid Visitante', 'Jersey visitante del Real Madrid, temporada 2026/27.', 949, 450, 7, 7, 1, 'camiseta-real-madrid-visitante.webp', 'espaldas/espalda-real-madrid-visitante.webp', 'visitante', 1, '2026-12-04 10:47:42');

-- Tabla: productos_temp
DROP TABLE IF EXISTS productos_temp;
CREATE TABLE productos_temp(
  id INT,
  codigo_barras TEXT,
  nombre TEXT,
  descripcion TEXT,
  precio REAL,
  costo REAL,
  liga_id INT,
  categoria_id INT,
  personalizable INT,
  imagen TEXT,
  activo INT,
  fecha_alta TEXT,
  variante TEXT,
  imagen_espalda TEXT
);

INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (1, 'SV-LMX-001', 'Camiseta América Local', 'Jersey local del Club América, temporada 2026/27.', 899, 420, 1, 1, 1, 'camiseta-america-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-america-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (2, 'SV-LMX-002', 'Camiseta Cruz Azul Visitante', 'Jersey visitante de Cruz Azul, temporada 2026/27.', 899, 420, 1, 1, 1, 'camiseta-cruz-azul-visitante.webp', 1, '2026-11-26 16:42:26', 'visitante', 'espalda-cruz-azul-visitante.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (3, 'SV-PL-001', 'Camiseta Liverpool Local', 'Jersey local del Liverpool FC, temporada 2026/27.', 999, 480, 2, 2, 1, 'camiseta-liverpool-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-liverpool-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (4, 'SV-BL-001', 'Camiseta Bayern Múnich Local', 'Jersey local del Bayern Múnich, temporada 2026/27.', 999, 480, 3, 3, 1, 'camiseta-bayern-munich-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-bayern-munich-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (5, 'SV-L1-001', 'Camiseta PSG Local', 'Jersey local del Paris Saint-Germain, temporada 2026/27.', 949, 450, 4, 4, 1, 'camiseta-psg-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-psg-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (6, 'SV-SA-001', 'Camiseta Inter de Milán Local', 'Jersey local del Inter de Milán, temporada 2026/27.', 949, 450, 5, 5, 1, 'camiseta-inter-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-inter-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (7, 'SV-BR-001', 'Camiseta Flamengo Local', 'Jersey local del Flamengo, temporada 2026.', 899, 420, 6, 6, 1, 'camiseta-flamengo-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-flamengo-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (8, 'SV-PL-002', 'Camiseta Aston Villa Local', 'Jersey local del Aston Villa, temporada 2026/27.', 999, 480, 2, 2, 1, 'camiseta-aston-villa-local.webp', 1, '2026-11-26 16:42:26', 'local', 'espalda-aston-villa-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (9, 'SV-ES-001', 'Jersey Gen.G Esports', 'Jersey única de Gen.G Esports, temporada 2026.', 849, 380, 8, 8, 1, 'camiseta-geng-esports.webp', 1, '2026-11-26 16:42:26', 'unica', 'espalda-geng-esports.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (10, 'SV-ES-002', 'Jersey Leviatán Esports', 'Jersey única de Leviatán Esports, temporada 2026.', 849, 380, 8, 8, 1, 'camiseta-leviatan-esports.png', 1, '2026-11-26 16:42:26', 'unica', 'espalda-leviatan-esports.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (11, 'SV-PL-003', 'Camiseta Manchester City Visitante', 'Jersey visitante del Manchester City, temporada 2026/27.', 999, 480, 2, 2, 1, 'camiseta-manchester-city-visitante.webp', 1, '2026-11-27 12:42:27', 'visitante', 'espalda-manchester-city-visitante.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (12, 'SV-LMX-003', 'Camiseta Santos Laguna Local', 'Jersey local de Santos Laguna, temporada 2026/27.', 899, 420, 1, 1, 1, 'camiseta-santos-laguna-local.webp', 1, '2026-11-27 12:42:27', 'local', 'espalda-santos-laguna-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (13, 'SV-BL-002', 'Camiseta Borussia Dortmund Local', 'Jersey local del Borussia Dortmund, temporada 2026/27.', 999, 480, 3, 3, 1, 'camiseta-dortmund-local.webp', 1, '2026-11-27 12:42:27', 'local', 'espalda-dortmund-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (14, 'SV-BL-003', 'Camiseta Stuttgart Local', 'Jersey local del Stuttgart, temporada 2026/27.', 999, 480, 3, 3, 1, 'camiseta-stuttgart-local.png', 1, '2026-11-27 12:42:27', 'local', 'espalda-stuttgart-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (15, 'SV-L1-002', 'Camiseta RC Lens Local', 'Jersey local del RC Lens, temporada 2026/27.', 949, 450, 4, 4, 1, 'camiseta-lens-local.png', 1, '2026-11-27 12:42:27', 'local', 'espalda-lens-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (16, 'SV-L1-003', 'Camiseta Olympique Lyonnais Local', 'Jersey local del Olympique Lyonnais, temporada 2026/27.', 949, 450, 4, 4, 1, 'camiseta-lyon-local.webp', 1, '2026-11-27 12:42:27', 'local', 'espalda-lyon-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (17, 'SV-SA-002', 'Camiseta AC Milan Visitante', 'Jersey visitante del AC Milan, temporada 2026/27.', 949, 450, 5, 5, 1, 'camiseta-milan-visitante.webp', 1, '2026-11-27 12:42:27', 'visitante', 'espalda-milan-visitante.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (18, 'SV-SA-003', 'Camiseta AS Roma Local', 'Jersey local de la AS Roma, temporada 2026/27.', 949, 450, 5, 5, 1, 'camiseta-roma-local.webp', 1, '2026-11-27 12:42:27', 'local', 'espalda-roma-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (19, 'SV-BR-002', 'Camiseta Fluminense Local', 'Jersey local del Fluminense, temporada 2026.', 899, 420, 6, 6, 1, 'camiseta-fluminense-local.webp', 1, '2026-11-27 12:42:27', 'local', 'espalda-fluminense-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (20, 'SV-BR-003', 'Camiseta Bahia Local', 'Jersey local del Bahia, temporada 2026.', 899, 420, 6, 6, 1, 'camiseta-bahia-local.webp', 1, '2026-11-27 12:42:27', 'local', 'espalda-bahia-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (21, 'SV-ES-003', 'Jersey Faze Clan', 'Jersey única de Faze Clan, temporada 2026.', 849, 380, 8, 8, 1, 'camiseta-faze-clan-esports.webp', 1, '2026-11-27 12:42:27', 'unica', 'espalda-faze-clan-esports.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (22, 'SV-LL-001', 'Camiseta Barcelona Local', 'Jersey local del FC Barcelona, temporada 2026/27.', 949, 450, 7, 7, 1, 'camiseta-barcelona-local.png', 1, '2026-11-30 17:16:36', 'local', 'espalda-barcelona-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (23, 'SV-LL-002', 'Camiseta Betis Local', 'Jersey local del Real Betis, temporada 2026/27.', 949, 450, 7, 7, 1, 'camiseta-betis-local.webp', 1, '2026-11-30 17:16:36', 'local', 'espalda-betis-local.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (24, 'SV-LL-003', 'Camiseta Real Madrid Visitante', 'Jersey visitante del Real Madrid, temporada 2026/27.', 949, 450, 7, 7, 1, 'camiseta-real-madrid-visitante.webp', 1, '2026-11-30 17:16:36', 'visitante', 'espalda-real-madrid-visitante.webp');
INSERT INTO productos_temp (id, codigo_barras, nombre, descripcion, precio, costo, liga_id, categoria_id, personalizable, imagen, activo, fecha_alta, variante, imagen_espalda) VALUES (25, 'SV-LHL-889', 'Camisets Ajax', 'Ajax Local', 999, 480, NULL, 9, 1, 'camiseta-b0c49dd687.webp', 1, '2026-12-04 10:02:38', 'local', 'espalda-c1bba6514d.png');

-- Tabla: recuperacion_claves
DROP TABLE IF EXISTS recuperacion_claves;
CREATE TABLE recuperacion_claves (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  usuario_id INTEGER NOT NULL REFERENCES usuarios(id) ON DELETE CASCADE,
  token_hash TEXT NOT NULL UNIQUE,
  expira_en TEXT NOT NULL,
  usado INTEGER NOT NULL DEFAULT 0,
  creado_en TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);


-- Tabla: roles
DROP TABLE IF EXISTS roles;
CREATE TABLE roles (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  nombre TEXT NOT NULL UNIQUE,
  descripcion TEXT
);

INSERT INTO roles (id, nombre, descripcion) VALUES (1, 'cliente', 'Compra, personaliza y consulta sus pedidos');
INSERT INTO roles (id, nombre, descripcion) VALUES (2, 'inventario', 'Registra artículos y controla existencias');
INSERT INTO roles (id, nombre, descripcion) VALUES (3, 'logistica', 'Prepara, envía y actualiza el estado del pedido');
INSERT INTO roles (id, nombre, descripcion) VALUES (4, 'soporte', 'Atiende consultas de clientes en modo lectura');
INSERT INTO roles (id, nombre, descripcion) VALUES (5, 'administrador', 'Reportes, ligas, categorías y cuentas del personal');

-- Tabla: sqlite_sequence
DROP TABLE IF EXISTS sqlite_sequence;
CREATE TABLE sqlite_sequence(name,seq);

INSERT INTO sqlite_sequence (name, seq) VALUES ('roles', 5);
INSERT INTO sqlite_sequence (name, seq) VALUES ('tallas', 5);
INSERT INTO sqlite_sequence (name, seq) VALUES ('usuarios', 6);
INSERT INTO sqlite_sequence (name, seq) VALUES ('direcciones', 3);
INSERT INTO sqlite_sequence (name, seq) VALUES ('pedidos', 23);
INSERT INTO sqlite_sequence (name, seq) VALUES ('pagos', 23);
INSERT INTO sqlite_sequence (name, seq) VALUES ('historial_estados', 59);
INSERT INTO sqlite_sequence (name, seq) VALUES ('notificaciones', 70);
INSERT INTO sqlite_sequence (name, seq) VALUES ('consultas', 4);
INSERT INTO sqlite_sequence (name, seq) VALUES ('consulta_respuestas', 7);
INSERT INTO sqlite_sequence (name, seq) VALUES ('carrito', 26);
INSERT INTO sqlite_sequence (name, seq) VALUES ('recuperacion_claves', 6);
INSERT INTO sqlite_sequence (name, seq) VALUES ('categorias', 9);
INSERT INTO sqlite_sequence (name, seq) VALUES ('productos', 25);
INSERT INTO sqlite_sequence (name, seq) VALUES ('pedido_detalle', 32);
INSERT INTO sqlite_sequence (name, seq) VALUES ('ligas_tmp', 8);
INSERT INTO sqlite_sequence (name, seq) VALUES ('ligas', 8);

-- Tabla: tallas
DROP TABLE IF EXISTS tallas;
CREATE TABLE tallas (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  etiqueta TEXT NOT NULL UNIQUE
);

INSERT INTO tallas (id, etiqueta) VALUES (1, 'CH');
INSERT INTO tallas (id, etiqueta) VALUES (2, 'M');
INSERT INTO tallas (id, etiqueta) VALUES (3, 'G');
INSERT INTO tallas (id, etiqueta) VALUES (4, 'XG');
INSERT INTO tallas (id, etiqueta) VALUES (5, 'XXG');

-- Tabla: usuarios
DROP TABLE IF EXISTS usuarios;
CREATE TABLE usuarios (
  id INTEGER PRIMARY KEY AUTOINCREMENT,
  rol_id INTEGER NOT NULL REFERENCES roles(id),
  nombre TEXT NOT NULL,
  correo TEXT NOT NULL UNIQUE,
  contrasena_hash TEXT NOT NULL,
  activo INTEGER NOT NULL DEFAULT 1,
  fecha_registro TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO usuarios (id, rol_id, nombre, correo, contrasena_hash, activo, fecha_registro) VALUES (1, 1, 'Cliente Demo', 'cliente@sportvibes.test', '$2y$12$dQuA0IIaRtJzP388tJkZ0OgbX8QrdwyVUq92Omk.c6.ekPp5zA.Rq', 1, '2026-11-26 16:42:26');
INSERT INTO usuarios (id, rol_id, nombre, correo, contrasena_hash, activo, fecha_registro) VALUES (2, 5, 'Administrador Demo', 'admin@sportvibes.test', '$2y$12$ZbeWbIQmAbwudllXJ6fmieXJwTNAq33GEe5w5KYB14G1NJMF/tr.C', 1, '2026-11-26 16:42:26');
INSERT INTO usuarios (id, rol_id, nombre, correo, contrasena_hash, activo, fecha_registro) VALUES (3, 2, 'Inventario Demo', 'inventario@sportvibes.test', '$2y$12$h85PGdmYeBXeyLmHFh3ZcOxkUJS7aOjbqM1xxjQt3XsGWmrK9alxm', 1, '2026-11-26 16:42:26');
INSERT INTO usuarios (id, rol_id, nombre, correo, contrasena_hash, activo, fecha_registro) VALUES (4, 3, 'Logística Demo', 'logistica@sportvibes.test', '$2y$12$qgNXL/qGPvP7xWMlvMejw.4qXuBgZdkh5aHSwXHGvV4Mqdc7BeI8u', 1, '2026-11-26 16:42:26');
INSERT INTO usuarios (id, rol_id, nombre, correo, contrasena_hash, activo, fecha_registro) VALUES (5, 4, 'Soporte Demo', 'soporte@sportvibes.test', '$2y$12$MNYm/sLi5bw/9He2YNIh4ur.srntYW.lCPLtcGE/PPHXoklp18VUq', 1, '2026-11-26 16:42:26');
INSERT INTO usuarios (id, rol_id, nombre, correo, contrasena_hash, activo, fecha_registro) VALUES (6, 1, 'Leo Sanchez', 'sanchezleo8291@gmail.com', '$2y$12$tS7T7rKm9YWczfks6sO1e./AG7UY0b2ok2slHHx86MBwrmdt4sale', 1, '2026-12-03 17:45:19');

