-- =============================================================
-- SistemaWebHotel - Esquema + datos de demostración (ficticios)
-- Compatible con MySQL 5.7+/8 y MariaDB 10.3+
-- Nombres de tablas en minúsculas: funciona igual en Windows y Linux.
-- =============================================================
CREATE DATABASE IF NOT EXISTS bdhotel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE bdhotel;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS detalle_pago, tipos_pago, reservas, estados_reserva, habitaciones,
    estado_habitacion, tipo_habitacion, clientes, detalles_horario, asistencias, turnos,
    usuarios, estados, roles, personas;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE personas (
    dni        VARCHAR(9)   NOT NULL PRIMARY KEY,
    nombres    VARCHAR(50)  NOT NULL,
    apellidos  VARCHAR(50)  NOT NULL,
    direccion  VARCHAR(100),
    celular    VARCHAR(15),
    correo     VARCHAR(80)
) ENGINE=InnoDB;

CREATE TABLE roles (
    id_rol INT AUTO_INCREMENT PRIMARY KEY,
    cargo  VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE estados (
    id_estado  INT AUTO_INCREMENT PRIMARY KEY,
    nom_estado VARCHAR(10) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE usuarios (
    id_usuario   INT AUTO_INCREMENT PRIMARY KEY,
    usuario      VARCHAR(20)  NOT NULL UNIQUE,
    password     VARCHAR(255) NOT NULL,           -- password_hash() (bcrypt)
    fk_idrol     INT NOT NULL,
    fk_dni       VARCHAR(9) NOT NULL UNIQUE,
    fk_id_estado INT NOT NULL DEFAULT 1,
    FOREIGN KEY (fk_idrol)     REFERENCES roles(id_rol),
    FOREIGN KEY (fk_dni)       REFERENCES personas(dni) ON UPDATE CASCADE,
    FOREIGN KEY (fk_id_estado) REFERENCES estados(id_estado)
) ENGINE=InnoDB;

CREATE TABLE turnos (
    id_turno     INT AUTO_INCREMENT PRIMARY KEY,
    nombre_turno VARCHAR(10) NOT NULL,
    hora_entrada TIME NOT NULL,
    hora_salida  TIME NOT NULL
) ENGINE=InnoDB;

CREATE TABLE asistencias (
    id_asistencia     INT AUTO_INCREMENT PRIMARY KEY,
    nombre_asistencia VARCHAR(15) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE detalles_horario (
    fk_id_usuario    INT NOT NULL,
    fk_id_turno      INT NOT NULL,
    fecha            DATE NOT NULL,
    fk_id_asistencia INT NOT NULL,
    FOREIGN KEY (fk_id_usuario)    REFERENCES usuarios(id_usuario),
    FOREIGN KEY (fk_id_turno)      REFERENCES turnos(id_turno),
    FOREIGN KEY (fk_id_asistencia) REFERENCES asistencias(id_asistencia)
) ENGINE=InnoDB;

CREATE TABLE clientes (
    id_cliente INT AUTO_INCREMENT PRIMARY KEY,
    fk_dni     VARCHAR(9) NOT NULL UNIQUE,
    FOREIGN KEY (fk_dni) REFERENCES personas(dni) ON UPDATE CASCADE
) ENGINE=InnoDB;

CREATE TABLE tipo_habitacion (
    id_tipo      INT AUTO_INCREMENT PRIMARY KEY,
    nom_tipo     VARCHAR(20)   NOT NULL,
    precio_noche DECIMAL(10,2) NOT NULL DEFAULT 0
) ENGINE=InnoDB;

CREATE TABLE estado_habitacion (
    id_estado_habitacion INT AUTO_INCREMENT PRIMARY KEY,
    nombre_estado        VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE habitaciones (
    id_habitacion           INT AUTO_INCREMENT PRIMARY KEY,
    numero_habitacion       INT  NOT NULL UNIQUE,
    descripcion             TEXT NOT NULL,
    fk_id_tipo              INT  NOT NULL,
    fk_id_estado_habitacion INT  NOT NULL,
    FOREIGN KEY (fk_id_tipo)              REFERENCES tipo_habitacion(id_tipo),
    FOREIGN KEY (fk_id_estado_habitacion) REFERENCES estado_habitacion(id_estado_habitacion)
) ENGINE=InnoDB;

CREATE TABLE estados_reserva (
    id_estado_reserva INT AUTO_INCREMENT PRIMARY KEY,
    nombre            VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE reservas (
    id_reserva            INT AUTO_INCREMENT PRIMARY KEY,
    fk_id_cliente         INT NOT NULL,
    fk_id_usuario         INT NOT NULL,
    fk_id_habitacion      INT NOT NULL,
    precio                DECIMAL(10,2) NOT NULL,
    fecha_inicio          DATE NOT NULL,
    fecha_salida          DATE NOT NULL,
    fk_id_estados_reserva INT NOT NULL DEFAULT 1,
    creado_en             DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (fk_id_cliente)         REFERENCES clientes(id_cliente),
    FOREIGN KEY (fk_id_usuario)         REFERENCES usuarios(id_usuario),
    FOREIGN KEY (fk_id_habitacion)      REFERENCES habitaciones(id_habitacion),
    FOREIGN KEY (fk_id_estados_reserva) REFERENCES estados_reserva(id_estado_reserva)
) ENGINE=InnoDB;

CREATE TABLE tipos_pago (
    id_tipo_pago INT AUTO_INCREMENT PRIMARY KEY,
    nombre_tipo  VARCHAR(20) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE detalle_pago (
    id_pago         INT AUTO_INCREMENT PRIMARY KEY,
    fk_id_reserva   INT NOT NULL,
    fk_id_tipo_pago INT NOT NULL,
    fecha_pago      DATETIME NOT NULL,
    monto           DECIMAL(10,2) NOT NULL,
    referencia      VARCHAR(40),
    FOREIGN KEY (fk_id_reserva)   REFERENCES reservas(id_reserva) ON DELETE CASCADE,
    FOREIGN KEY (fk_id_tipo_pago) REFERENCES tipos_pago(id_tipo_pago)
) ENGINE=InnoDB;

-- ---------------------------------------------------------------
-- Catálogos
-- ---------------------------------------------------------------
INSERT INTO roles (id_rol, cargo) VALUES (1,'Administrador'),(2,'Recepcionista');
INSERT INTO estados (id_estado, nom_estado) VALUES (1,'Activo'),(2,'Inactivo');
INSERT INTO turnos (nombre_turno, hora_entrada, hora_salida) VALUES
 ('Mañana','07:00','15:00'),('Tarde','15:00','23:00'),('Noche','23:00','07:00');
INSERT INTO asistencias (nombre_asistencia) VALUES ('Asistió'),('Tardanza'),('Falta');
INSERT INTO tipo_habitacion (id_tipo, nom_tipo, precio_noche) VALUES
 (1,'Simple',90.00),(2,'Doble',140.00),(3,'Matrimonial',160.00),(4,'Suite',280.00);
INSERT INTO estado_habitacion (id_estado_habitacion, nombre_estado) VALUES
 (1,'Disponible'),(2,'Ocupada'),(3,'Mantenimiento');
INSERT INTO estados_reserva (id_estado_reserva, nombre) VALUES
 (1,'Confirmada'),(2,'En curso'),(3,'Finalizada'),(4,'Cancelada');
INSERT INTO tipos_pago (id_tipo_pago, nombre_tipo) VALUES
 (1,'Efectivo'),(2,'Tarjeta (demo)'),(3,'Yape/Plin (demo)'),(4,'Transferencia');

-- ---------------------------------------------------------------
-- Datos ficticios de demostración (personas inventadas)
-- Contraseñas: admin / Admin123   ·   recepcion / Recepcion123
-- ---------------------------------------------------------------
INSERT INTO personas (dni, nombres, apellidos, direccion, celular, correo) VALUES
 ('10000001','Ana','Demo Administradora','Av. Ejemplo 123','900000001','admin@demo.local'),
 ('10000002','Luis','Demo Recepción','Jr. Prueba 456','900000002','recepcion@demo.local'),
 ('20000001','Carla','Quispe Ficticio','Calle Uno 1','911111111','carla@demo.local'),
 ('20000002','Jorge','Ramos Ficticio','Calle Dos 2','922222222','jorge@demo.local'),
 ('20000003','María','Torres Ficticio','Calle Tres 3','933333333','maria@demo.local');

INSERT INTO usuarios (usuario, password, fk_idrol, fk_dni, fk_id_estado) VALUES
 ('admin',     '$2y$10$IgeDg9L8sNlF6.mwFkAObOW9.GIAulpVA9P/29srS6w/mRUWTzs1q', 1, '10000001', 1),
 ('recepcion', '$2y$10$qOmPJEGqUhFlkKfAWlMAx.6NkhqEWg/bljII3yLZSFbwe5wWqFsD2', 2, '10000002', 1);

INSERT INTO clientes (fk_dni) VALUES ('20000001'),('20000002'),('20000003');

INSERT INTO habitaciones (numero_habitacion, descripcion, fk_id_tipo, fk_id_estado_habitacion) VALUES
 (101,'Simple con vista interior, baño privado',1,1),
 (102,'Simple con escritorio de trabajo',1,1),
 (201,'Doble con dos camas de plaza y media',2,2),
 (202,'Doble con balcón',2,1),
 (301,'Matrimonial con cama queen',3,1),
 (302,'Matrimonial con tina',3,3),
 (401,'Suite con sala y vista a la ciudad',4,1);

INSERT INTO reservas (fk_id_cliente, fk_id_usuario, fk_id_habitacion, precio, fecha_inicio, fecha_salida, fk_id_estados_reserva) VALUES
 (1, 2, 3, 280.00, CURDATE() - INTERVAL 1 DAY, CURDATE() + INTERVAL 1 DAY, 2),
 (2, 2, 5, 320.00, CURDATE() + INTERVAL 3 DAY, CURDATE() + INTERVAL 5 DAY, 1),
 (3, 1, 1, 90.00,  CURDATE() - INTERVAL 10 DAY, CURDATE() - INTERVAL 9 DAY, 3);

INSERT INTO detalle_pago (fk_id_reserva, fk_id_tipo_pago, fecha_pago, monto, referencia) VALUES
 (1, 1, NOW(), 140.00, 'Adelanto'),
 (3, 3, NOW() - INTERVAL 9 DAY, 90.00, 'DEMO-0001');
