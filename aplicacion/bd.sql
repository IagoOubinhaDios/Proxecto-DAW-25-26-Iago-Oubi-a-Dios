DROP DATABASE IF EXISTS adopciones_animales;

CREATE DATABASE adopciones_animales;
USE adopciones_animales;

CREATE TABLE REFUGIOS (
    id_refugio INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(150) NOT NULL,
    descripcion TEXT,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20),
    direccion VARCHAR(255) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    provincia VARCHAR(100) NOT NULL,
    comunidad VARCHAR(100) NOT NULL,
    fotografia VARCHAR(255),
    fecha_alta DATETIME NOT NULL
);

CREATE TABLE TIPOS_USUARIO (
    id_tipo INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO `TIPOS_USUARIO`(`id_tipo`, `nombre`) 
VALUES ('1','Administrador'),('2','Usuario'),('3','Refugio');

CREATE TABLE USUARIOS (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre_usuario VARCHAR(50) NOT NULL,
    nombre VARCHAR(100),
    apellidos VARCHAR(150),
    email VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    localizacion VARCHAR(150),
    id_tipo INT NOT NULL,
    estado VARCHAR(50) NOT NULL,
    fotografia VARCHAR(255),
    fecha_registro DATETIME NOT NULL,
    premium BOOL NOT NULL,
    id_refugio INT,
    FOREIGN KEY (id_tipo) REFERENCES TIPOS_USUARIO(id_tipo),
    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio)
);

CREATE TABLE ESTADOS_ANIMAL (
    id_estado INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL
);

INSERT INTO `ESTADOS_ANIMAL`(`id_estado`, `nombre`) 
VALUES ('1','Disponible'),('2','No disponible'),('3','Adoptado');

CREATE TABLE ANIMALES (
    id_animal INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    raza VARCHAR(100) NOT NULL,
    sexo VARCHAR(20) NOT NULL,
    edad INT NOT NULL,
    tamano DECIMAL(5,2) NOT NULL,
    peso DECIMAL(5,2) NOT NULL,
    descripcion TEXT,
    id_estado INT NOT NULL,
    fecha_publicacion DATETIME NOT NULL,
    fotografia VARCHAR(255),
    id_refugio INT NOT NULL,
    FOREIGN KEY (id_estado) REFERENCES ESTADOS_ANIMAL(id_estado),
    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio)
);

CREATE TABLE HISTORIAL_ESTADOS_ANIMAL (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    id_estado INT NOT NULL,
    id_animal INT NOT NULL,
    fecha_cambio DATETIME NOT NULL,
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal),
    FOREIGN KEY (id_estado) REFERENCES ESTADOS_ANIMAL(id_estado)
);

CREATE TABLE FAVORITOS (
    id_favorito INT AUTO_INCREMENT PRIMARY KEY,
    id_usuario INT NOT NULL,
    id_animal INT NOT NULL,
    fecha DATETIME NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal)
);

CREATE TABLE MENSAJES (
    id_mensaje INT AUTO_INCREMENT PRIMARY KEY,
    contenido TEXT NOT NULL,
    fecha_envio DATETIME NOT NULL,
    id_usuario INT NOT NULL,
    id_refugio INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio)
);

CREATE TABLE COMENTARIOS (
    id_comentario INT AUTO_INCREMENT PRIMARY KEY,
    contenido TEXT NOT NULL,
    puntuacion INT NOT NULL,
    fecha DATETIME NOT NULL,
    id_usuario INT NOT NULL,
    id_animal INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal)
);

CREATE TABLE NOTIFICACIONES (
    id_notificacion INT AUTO_INCREMENT PRIMARY KEY,
    tipo VARCHAR(50) NOT NULL,
    mensaje TEXT NOT NULL,
    leida BOOLEAN NOT NULL,
    fecha DATETIME NOT NULL,
    id_usuario INT NOT NULL,
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario)
);

CREATE TABLE ENFERMEDADES (
    id_enfermedad INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    tratamiento TEXT,
    contagiosa BOOLEAN
);

CREATE TABLE ANIMAL_ENFERMEDAD (
    id_animal INT NOT NULL,
    id_enfermedad INT NOT NULL,
    fecha_diagnostico DATE,
    estado VARCHAR(50) NOT NULL,
    observaciones TEXT,
    PRIMARY KEY (id_animal, id_enfermedad),
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal),
    FOREIGN KEY (id_enfermedad) REFERENCES ENFERMEDADES(id_enfermedad)
);

CREATE TABLE ESTADOS_ADOPCION (
   id_estado INT AUTO_INCREMENT PRIMARY KEY,
   nombre VARCHAR(50) NOT NULL
);

INSERT INTO `ESTADOS_ADOPCION`(`id_estado`, `nombre`) 
VALUES ('1','Pendiente'),('2','Aceptada'),
('3','Rechazada'),('4','Cancelada');

CREATE TABLE ADOPCIONES (
    id_adopcion INT AUTO_INCREMENT PRIMARY KEY,
    id_estado INT NOT NULL,
    mensaje TEXT,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    fecha DATETIME NOT NULL,
    id_usuario INT NOT NULL,
    id_animal INT NOT NULL,
    id_refugio INT NOT NULL,
    
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal),
    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio),
    FOREIGN KEY (id_estado) REFERENCES ESTADOS_ADOPCION(id_estado)
);