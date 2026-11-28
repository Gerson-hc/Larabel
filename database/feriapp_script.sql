-- =====================================================================
-- FeriApp - Script de base de datos (MySQL 8)
-- Equipo GAES 3 - SENA ADSO, Ficha 3478080
-- =====================================================================

DROP DATABASE IF EXISTS feriapp;
CREATE DATABASE feriapp CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE feriapp;

CREATE TABLE rol (
  id_rol INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(30) NOT NULL UNIQUE,
  descripcion VARCHAR(150)
) ENGINE=InnoDB;

CREATE TABLE usuario (
  id_usuario INT AUTO_INCREMENT PRIMARY KEY,
  id_rol INT NOT NULL,
  nombres VARCHAR(80) NOT NULL,
  apellidos VARCHAR(80) NOT NULL,
  correo VARCHAR(120) NOT NULL UNIQUE,
  contrasena_hash VARCHAR(255) NOT NULL,
  telefono VARCHAR(20),
  estado VARCHAR(10) NOT NULL DEFAULT 'activo' CHECK (estado IN ('activo','inactivo')),
  fecha_registro DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_rol) REFERENCES rol(id_rol)
) ENGINE=InnoDB;

CREATE TABLE productor (
  id_productor INT AUTO_INCREMENT PRIMARY KEY,
  id_usuario INT NOT NULL UNIQUE,
  nombre_comercial VARCHAR(100) NOT NULL,
  tipo VARCHAR(10) NOT NULL CHECK (tipo IN ('productor','vendedor')),
  descripcion VARCHAR(255),
  FOREIGN KEY (id_usuario) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE plaza (
  id_plaza INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL UNIQUE,
  localidad VARCHAR(60) NOT NULL,
  ciudad VARCHAR(60) NOT NULL DEFAULT 'Bogotá'
) ENGINE=InnoDB;

CREATE TABLE local_comercial (
  id_local INT AUTO_INCREMENT PRIMARY KEY,
  id_plaza INT NOT NULL,
  id_productor INT,
  codigo VARCHAR(20) NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255),
  pos_x DECIMAL(6,2),
  pos_y DECIMAL(6,2),
  estado VARCHAR(12) NOT NULL DEFAULT 'abierto' CHECK (estado IN ('abierto','cerrado','disponible')),
  UNIQUE (id_plaza, codigo),
  FOREIGN KEY (id_plaza) REFERENCES plaza(id_plaza),
  FOREIGN KEY (id_productor) REFERENCES productor(id_productor)
) ENGINE=InnoDB;

CREATE TABLE categoria (
  id_categoria INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(50) NOT NULL UNIQUE
) ENGINE=InnoDB;

CREATE TABLE producto (
  id_producto INT AUTO_INCREMENT PRIMARY KEY,
  id_local INT NOT NULL,
  id_categoria INT NOT NULL,
  nombre VARCHAR(100) NOT NULL,
  descripcion VARCHAR(255),
  unidad_medida VARCHAR(20) NOT NULL,
  precio DECIMAL(10,2) NOT NULL CHECK (precio >= 0),
  activo TINYINT NOT NULL DEFAULT 1,
  FOREIGN KEY (id_local) REFERENCES local_comercial(id_local),
  FOREIGN KEY (id_categoria) REFERENCES categoria(id_categoria)
) ENGINE=InnoDB;

CREATE TABLE inventario (
  id_inventario INT AUTO_INCREMENT PRIMARY KEY,
  id_producto INT NOT NULL UNIQUE,
  cantidad DECIMAL(10,2) NOT NULL DEFAULT 0 CHECK (cantidad >= 0),
  stock_minimo DECIMAL(10,2) NOT NULL DEFAULT 0,
  fecha_actualizacion DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
) ENGINE=InnoDB;

CREATE TABLE venta (
  id_venta INT AUTO_INCREMENT PRIMARY KEY,
  id_cliente INT NOT NULL,
  id_local INT NOT NULL,
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  total DECIMAL(12,2) NOT NULL DEFAULT 0,
  estado VARCHAR(12) NOT NULL DEFAULT 'registrada' CHECK (estado IN ('registrada','lista','entregada','cancelada')),
  FOREIGN KEY (id_cliente) REFERENCES usuario(id_usuario),
  FOREIGN KEY (id_local) REFERENCES local_comercial(id_local)
) ENGINE=InnoDB;

CREATE TABLE detalle_venta (
  id_detalle INT AUTO_INCREMENT PRIMARY KEY,
  id_venta INT NOT NULL,
  id_producto INT NOT NULL,
  cantidad DECIMAL(10,2) NOT NULL CHECK (cantidad > 0),
  precio_unitario DECIMAL(10,2) NOT NULL,
  subtotal DECIMAL(12,2) NOT NULL,
  UNIQUE (id_venta, id_producto),
  FOREIGN KEY (id_venta) REFERENCES venta(id_venta),
  FOREIGN KEY (id_producto) REFERENCES producto(id_producto)
) ENGINE=InnoDB;

CREATE TABLE calificacion_producto (
  id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
  id_producto INT NOT NULL,
  id_cliente INT NOT NULL,
  puntaje TINYINT NOT NULL CHECK (puntaje BETWEEN 1 AND 5),
  comentario VARCHAR(255),
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (id_producto, id_cliente),
  FOREIGN KEY (id_producto) REFERENCES producto(id_producto),
  FOREIGN KEY (id_cliente) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

CREATE TABLE calificacion_local (
  id_calificacion INT AUTO_INCREMENT PRIMARY KEY,
  id_local INT NOT NULL,
  id_cliente INT NOT NULL,
  puntaje TINYINT NOT NULL CHECK (puntaje BETWEEN 1 AND 5),
  comentario VARCHAR(255),
  fecha DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE (id_local, id_cliente),
  FOREIGN KEY (id_local) REFERENCES local_comercial(id_local),
  FOREIGN KEY (id_cliente) REFERENCES usuario(id_usuario)
) ENGINE=InnoDB;

INSERT INTO rol (id_rol, nombre, descripcion) VALUES
 (1,'administrador','Gestiona plazas, locales, productores y usuarios'),
 (2,'productor_vendedor','Gestiona sus productos, inventario y ventas'),
 (3,'cliente','Consulta el catálogo, compra y califica');

INSERT INTO plaza (id_plaza, nombre, localidad) VALUES
 (1,'Plaza de Mercado La Perseverancia','Santa Fe'),
 (2,'Plaza de Mercado Quirigua','Engativá');

INSERT INTO local_comercial (id_local, id_plaza, id_productor, codigo, nombre, descripcion, pos_x, pos_y, estado) VALUES
 (1,1,NULL,'A-01','Frutas Don Carlos','Frutas frescas de temporada',1.00,1.00,'abierto'),
 (2,1,NULL,'A-02','Verduras La Huerta','Verduras, tubérculos y hierbas',2.00,1.00,'abierto'),
 (3,1,NULL,'B-01','Lácteos Torres','Quesos y derivados lácteos',1.00,2.00,'abierto'),
 (4,1,NULL,'B-02','Local disponible B-02',NULL,2.00,2.00,'disponible');

INSERT INTO categoria (id_categoria, nombre) VALUES
 (1,'Frutas'),(2,'Verduras'),(3,'Lácteos y derivados'),(4,'Tubérculos'),(5,'Hierbas aromáticas');

INSERT INTO producto (id_producto, id_local, id_categoria, nombre, unidad_medida, precio) VALUES
 (1,1,1,'Mango Tommy','kg',6500),
 (2,1,1,'Banano','kg',3200),
 (3,1,1,'Mora de Castilla','libra',4500),
 (4,2,2,'Tomate chonto','kg',3800),
 (5,2,2,'Cebolla larga','atado',2500),
 (6,2,4,'Papa pastusa','kg',2800),
 (7,2,5,'Cilantro','atado',1000),
 (8,3,3,'Queso campesino','libra',11000),
 (9,3,3,'Cuajada','libra',9000);

INSERT INTO inventario (id_inventario, id_producto, cantidad, stock_minimo) VALUES
 (1,1,40,10),(2,2,60,15),(3,3,8,10),(4,4,50,10),(5,5,30,10),
 (6,6,120,30),(7,7,25,10),(8,8,20,5),(9,9,12,5);
