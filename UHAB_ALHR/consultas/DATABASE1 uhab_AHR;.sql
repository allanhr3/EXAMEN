CREATE DATABASE IF NOT EXISTS uhab;
USE uhab;

CREATE TABLE alumnos (
    id_alumno INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellido VARCHAR(100) NOT NULL,
    edad INT NOT NULL,
    carrera VARCHAR(100),
    correo VARCHAR(150),
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;


CREATE TABLE clases (
    id_clase INT AUTO_INCREMENT PRIMARY KEY,
    nombre_clase VARCHAR(100) NOT NULL,
    profesor VARCHAR(100) NOT NULL,
    horario VARCHAR(50),
    creditos INT DEFAULT 3,
    aula VARCHAR(20)
) ENGINE=InnoDB;


CREATE TABLE notas (
    id_nota INT AUTO_INCREMENT PRIMARY KEY,
    id_alumno INT NOT NULL,
    id_clase INT NOT NULL,
    calificacion DECIMAL(4,2) NOT NULL,
    observaciones TEXT,
    fecha_evaluacion DATE DEFAULT (CURRENT_DATE),
    FOREIGN KEY (id_alumno) REFERENCES alumnos(id_alumno) ON DELETE CASCADE,
    FOREIGN KEY (id_clase) REFERENCES clases(id_clase) ON DELETE CASCADE
) ENGINE=InnoDB;

INSERT INTO alumnos (nombre, apellido, edad, carrera, correo) VALUES
('Allan', 'Hernández', 31, 'Ingeniería en Sistemas', 'allan.hdz@uhab.mx'),
('María', 'López', 25, 'Contaduría', 'maria.lopez@uhab.mx'),
('alexis', 'Ramírez', 22, 'Administración', 'jose.ramirez@uhab.mx'),
('Emmanuel', 'Gómez', 23, 'Arquitectura', 'fer.gomez@uhab.mx'),
('diego', 'Torres', 24, 'Derecho', 'luis.torres@uhab.mx');


INSERT INTO clases (nombre_clase, profesor, horario, creditos, aula) VALUES
('Base de Datos', 'Ing. Jose luis', 'Lunes 10:00-12:00', 4, 'A101'),
('Programación Web', 'Mtra. Silvia ', 'Martes 9:00-11:00', 3, 'B203'),
('ingenieria economica', 'Ing. Uriel', 'Miércoles 8:00-10:00', 5, 'C105'),
('Diseño redes', 'ing. javier', 'Jueves 11:00-13:00', 4, 'D210'),
('Derecho Civil', 'Lic. José Mrales', 'Viernes 9:00-11:00', 3, 'E108');


INSERT INTO notas (id_alumno, id_clase, calificacion, observaciones) VALUES
(1, 1, 9.5, 'Excelente manejo de SQL.'),
(2, 3, 8.7, 'Buen desempeño.'),
(3, 2, 7.8, 'Cumple con los proyectos.'),
(4, 4, 9.0, 'Diseños buenos.'),
(5, 5, 8.2, ' necesita más participación.');