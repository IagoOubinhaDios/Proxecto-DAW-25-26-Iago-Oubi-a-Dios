# FASE DE DESEÑO

- [FASE DE DESEÑO](#fase-de-deseño)
  - [1- Diagrama da arquitectura](#1--diagrama-da-arquitectura)
    - [🔷 Diagrama xeral da arquitectura](#-diagrama-xeral-da-arquitectura)
    - [🔷 Explicación da arquitectura](#-explicación-da-arquitectura)
      - [1. Frontend (Cliente)](#1-frontend-cliente)
      - [2. Backend (Servidor)](#2-backend-servidor)
      - [3. Base de datos](#3-base-de-datos)
    - [🔷 Infraestrutura e despregue](#-infraestrutura-e-despregue)
  - [2- Casos de uso](#2--casos-de-uso)
    - [🔷 Diagrama xeral de casos de uso](#-diagrama-xeral-de-casos-de-uso)
  - [3- Diagrama de Base de Datos](#3--diagrama-de-base-de-datos)
  - [4- Deseño de interface de usuarios](#4--deseño-de-interface-de-usuarios)


## 1- Diagrama da arquitectura

A continuación represéntase a arquitectura xeral da aplicación web de adopción de animais, baseada nun modelo clásico cliente-servidor con separación entre **frontend**, **backend** e **base de datos**.

---

### 🔷 Diagrama xeral da arquitectura
```
            ┌───────────────────────────────┐
            │          USUARIO              │
            │ (Navegador web / Móbil)       │
            └───────────────┬───────────────┘
                            │ HTTP/HTTPS
                            ▼
            ┌───────────────────────────────┐
            │           FRONTEND            │
            │  HTML5 + CSS3 + JavaScript    │
            │                               │
            │ - Interface de usuario        │
            │ - Formularios                 │
            │ - Visualización de animais    │
            └───────────────┬───────────────┘
                            │ Peticións HTTP
                            ▼
            ┌───────────────────────────────┐
            │            BACKEND            │
            │              PHP              │
            │                               │
            │ - Lóxica da aplicación        │
            │ - Xestión de usuarios         │
            │ - Procesamento de formularios │
            │ - Control de sesións          │
            └───────────────┬───────────────┘
                            │ Consultas SQL
                            ▼
            ┌───────────────────────────────┐
            │        BASE DE DATOS          │
            │            MySQL              │
            │                               │
            │ - Usuarios                    │
            │ - Animais                     │
            │ - Refuxios                    │
            │ - Solicitudes de adopción     │
            └───────────────────────────────┘
```

---

### 🔷 Explicación da arquitectura
A arquitectura da aplicación segue un modelo **cliente-servidor**, estruturado en tres capas principais:

#### 1. Frontend (Cliente)
É a parte visible da aplicación coa que interactúan os usuarios a través do navegador web. Está desenvolvida con **HTML5, CSS3 e JavaScript** e permite:
- Consultar os animais dispoñibles para adopción.
- Ver detalles de cada mascota.
- Enviar formularios de contacto ou solicitude.
- Navegar pola aplicación de forma intuitiva.

#### 2. Backend (Servidor)
Desenvolvido en **PHP**, encárgase de xestionar toda a lóxica da aplicación:
- Procesa as peticións enviadas desde o frontend.
- Xestiona usuarios (rexistro, inicio de sesión).
- Administra os datos dos animais e refuxios.
- Valida e procesa formularios.
- Controla a seguridade e sesións.
Segue unha estrutura baseada no patrón **MVC (Modelo-Vista-Controlador)** para mellorar a organización do código.

#### 3. Base de datos
Utilízase **MySQL** para almacenar toda a información da aplicación:
- Datos dos usuarios.
- Información dos animais.
- Datos das protectoras/refuxios.
- Solicitudes de adopción.
O backend comunícase coa base de datos mediante consultas SQL para gardar, modificar ou recuperar información.

### 🔷 Infraestrutura e despregue
A aplicación estará aloxada nun **servidor web con Apache**, incluído nun hosting compatible con PHP e MySQL:
```
┌─────────────────────────────────────────────┐
│                HOSTING WEB                  │
│                                             │
│  ┌───────────────┐   ┌───────────────────┐  │
│  │ Servidor Web  │   │   Base de Datos   │  │
│  │   (Apache)    │   │      MySQL        │  │
│  │               │   │                   │  │
│  │  PHP Backend  │   │   Datos App       │  │
│  └───────────────┘   └───────────────────┘  │
│                                             │
│  Dominio + SSL (HTTPS)                      │
└─────────────────────────────────────────────┘
```



## 2- Casos de uso
A continuación represéntanse os principais casos de uso da aplicación, tendo en conta os tipos de usuarios definidos no apartado de análise, mostrando como cada tipo de usuario interactúa co sistema.

### 🔷 Diagrama xeral de casos de uso
```
        [Usuario anónimo] ---> (Ver animais)
                          ---> (Consultar información)

        [Usuario rexistrado] ---> (Iniciar sesión / Rexistro)
                             ---> (Ver animais)
                             ---> (Gardar preferencias)
                             ---> (Enviar solicitudes de adopción e mensaxes a refuxios)
                             ---> (Escribir comentarios sobre os animais)
                             ---> (Contactar con refuxios)
                             ---> (Xestionar perfil)

        [Refuxio Básico] ---> (Iniciar sesión / Rexistro)
                         ---> (Xestionar animais)
                         ---> (Ver solicitudes de adopción)
                         ---> (Ver mensaxes recibidsa e comentarios dos animais do refuxio)
                         ---> (Xestionar solicitudes)

        [Refuxio Premium] ---> (Todas funcións de Básico)
                          ---> (Solicitar promocións / anuncios)
                          ---> (Consultar estadísticas de animais adoptados, enfermos, etc.)
                          ---> (Contactar con outros refuxios)

        [Administrador] ---> (Xestionar usuarios)
                        ---> (Xestionar refuxios)
                        ---> (Moderar contidos)
                        ---> (Resolver incidencias)
                        ---> (Bloquear usuarios que rompan as normas)

        [Usuario bloqueado] ---> (Acceso restrinxido)
```



## 3- Diagrama de Base de Datos

Agora, detallaremos a información da base de datos inicial que usaremos para o desarrollo da aplicación.

**SQL**
```
CREATE DATABASE adopcion_animales;
USE adopcion_animales;

CREATE TABLE USUARIOS (
    id_usuario INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    contrasena VARCHAR(255) NOT NULL,
    telefono VARCHAR(20),
    localizacion VARCHAR(150),
    tipo_usuario VARCHAR(50) NOT NULL,
    estado VARCHAR(50) NOT NULL,
    fecha_registro DATETIME NOT NULL
);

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
    tipo_plan VARCHAR(50) NOT NULL,
    fecha_alta DATETIME NOT NULL
);

CREATE TABLE ANIMALES (
    id_animal INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    especie VARCHAR(50) NOT NULL,
    raza VARCHAR(100) NOT NULL,
    sexo VARCHAR(20) NOT NULL,
    edad INT NOT NULL,
    tamano VARCHAR(50) NOT NULL,
    peso DECIMAL(5,2) NOT NULL,
    descripcion TEXT,
    estado VARCHAR(50) NOT NULL,
    fecha_publicacion DATETIME NOT NULL,
    fotografia VARCHAR(255),
    id_refugio INT NOT NULL,

    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio)
);

CREATE TABLE SOLICITUDES (
    id_solicitud INT AUTO_INCREMENT PRIMARY KEY,
    fecha_solicitud DATETIME NOT NULL,
    estado VARCHAR(50) NOT NULL,
    mensaje TEXT,
    nombre VARCHAR(100) NOT NULL,
    apellidos VARCHAR(150) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NOT NULL,
    direccion VARCHAR(255) NOT NULL,
    codigo_postal VARCHAR(10) NOT NULL,
    fecha_cita DATETIME NOT NULL,
    id_usuario INT NOT NULL,
    id_animal INT NOT NULL,
    id_refugio INT NOT NULL,
    
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal),
    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio)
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

CREATE TABLE HISTORIAL_ESTADOS (
    id_historial INT AUTO_INCREMENT PRIMARY KEY,
    estado VARCHAR(50) NOT NULL,
    fecha_cambio DATETIME NOT NULL,
    id_animal INT NOT NULL,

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

CREATE TABLE ADOPCIONES (
    id_adopcion INT AUTO_INCREMENT PRIMARY KEY,
    fecha_adopcion DATETIME NOT NULL,
    observaciones TEXT,
    id_usuario INT NOT NULL,
    id_animal INT NOT NULL,
    id_refugio INT NOT NULL,
    id_solicitud INT NOT NULL,
    
    FOREIGN KEY (id_usuario) REFERENCES USUARIOS(id_usuario),
    FOREIGN KEY (id_animal) REFERENCES ANIMALES(id_animal),
    FOREIGN KEY (id_refugio) REFERENCES REFUGIOS(id_refugio),
    FOREIGN KEY (id_solicitud) REFERENCES SOLICITUDES(id_solicitud)
);
```

**Modelo Entidad/Relación:**

```mermaid
graph TD
%%------------------------------------
%% Fila 1: Usuarios y Refugios
subgraph fila1[" "]
    USUARIOS["USUARIOS
- id_usuario
- nombre
- apellidos
- email
- contrasena
- telefono
- localizacion
- tipo_usuario
- estado
- fecha_registro"]

    REFUGIOS["REFUGIOS
- id_refugio
- nombre
- descripcion
- email
- telefono
- direccion
- ciudad
- provincia
- comunidad
- tipo_plan
- fecha_alta"]

    NOTIFICACIONES["NOTIFICACIONES
- id_notificacion
- tipo
- mensaje
- leida
- fecha
- id_usuario"]
end

%% Fila 2: Animales
subgraph fila2[" "]
    ANIMALES["ANIMALES
- id_animal
- nombre
- especie
- raza
- sexo
- edad
- tamano
- peso
- descripcion
- estado
- fecha_publicacion
- fotografia
- id_refugio"]

    HISTORIAL_ESTADOS["HISTORIAL_ESTADOS
- id_historial
- estado
- fecha_cambio
- id_animal"]
end

%% Fila 3: Interacciones y Enfermedades
subgraph fila3[" "]
    MENSAJES["MENSAJES
- id_mensaje
- contenido
- fecha_envio
- id_usuario
- id_refugio"]

    COMENTARIOS["COMENTARIOS
- id_comentario
- contenido
- puntuacion
- fecha
- id_usuario
- id_animal"]

    FAVORITOS["FAVORITOS
- id_favorito
- id_usuario
- id_animal
- fecha"]

    ENFERMEDADES["ENFERMEDADES
- id_enfermedad
- nombre
- descripcion
- tratamiento
- contagiosa"]

    ANIMAL_ENFERMEDAD["ANIMAL_ENFERMEDAD
- id_animal
- id_enfermedad
- fecha_diagnostico
- estado
- observaciones"]
end

%% Fila 4: Solicitudes y Adopciones
subgraph fila4[" "]
    SOLICITUDES["SOLICITUDES
- id_solicitud
- fecha_solicitud
- estado
- mensaje
- nombre
- apellidos
- email
- telefono
- direccion
- codigo_postal
- fecha_cita
- id_usuario
- id_animal
- id_refugio"]

    ADOPCIONES["ADOPCIONES
- id_adopcion
- fecha_adopcion
- observaciones
- id_usuario
- id_animal
- id_refugio
- id_solicitud"]
end

%%------------------------------------
%% Relaciones con cardinalidad (solo entre filas adyacentes)
USUARIOS -->|1:N| SOLICITUDES
USUARIOS -->|1:N| NOTIFICACIONES
USUARIOS -->|1:N| FAVORITOS
USUARIOS -->|1:N| MENSAJES
USUARIOS -->|1:N| COMENTARIOS
USUARIOS -->|1:N| ADOPCIONES

REFUGIOS -->|1:N| ANIMALES
REFUGIOS -->|1:N| MENSAJES
REFUGIOS -->|1:N| ADOPCIONES

ANIMALES -->|1:N| HISTORIAL_ESTADOS
ANIMALES -->|1:N| COMENTARIOS
ANIMALES -->|1:N| FAVORITOS
ANIMALES -->|N:N| ANIMAL_ENFERMEDAD
ANIMALES -->|1:N| ADOPCIONES
ANIMALES -->|1:N| SOLICITUDES

ENFERMEDADES -->|N:N| ANIMAL_ENFERMEDAD

SOLICITUDES -->|1:1| ADOPCIONES
```

**Modelo relacional:**

![Modelo relacional](../doc/img/BaseDeDatos.PNG)

## 4- Deseño de interface de usuarios

Finalmente, en el siguiente proyecto de Figma mostramos algunos mockups de como se verían las distintas páginas, además de como se navegaría por ellas.

[**Mockups de usuario**](https://www.figma.com/design/Gj8wNKwD8QMWkCQejskb0f/Mockups-Proyecto?node-id=0-1&t=DFrxq5SxdXSLbUOL-1)

[**<-Anterior**](../../README.md)
