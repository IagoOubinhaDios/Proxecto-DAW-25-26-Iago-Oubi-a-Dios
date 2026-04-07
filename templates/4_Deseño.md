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
A continuación represéntanse os principais casos de uso da aplicación, tendo en conta os diferentes tipos de usuarios definidos anteriormente. Estes diagramas mostran como cada tipo de usuario interactúa co sistema.

### 🔷 Diagrama xeral de casos de uso
                ┌──────────────────────┐
                │   Usuario anónimo    │
                └──────────┬───────────┘
                           │
                           │
                           ▼
    ┌───────────────────────────────────────────────┐
    │                SISTEMA WEB                    │
    │                                               │
    │  - Ver animais dispoñibles                    │
    │  - Consultar información básica               │
    └───────────────────────────────────────────────┘


                ┌──────────────────────┐
                │ Usuario rexistrado   │
                └──────────┬───────────┘
                           │
                           ▼
    ┌───────────────────────────────────────────────┐
    │                SISTEMA WEB                    │
    │                                               │
    │  - Iniciar sesión / Rexistro                  │
    │  - Ver animais                                │
    │  - Gardar preferencias                        │
    │  - Enviar solicitudes de adopción             │
    │  - Contactar con refuxios                     │
    │  - Xestionar perfil                           │
    └───────────────────────────────────────────────┘


    ┌───────────────────────────────────────────────┐
    │      Refuxio / Protectora (Básico)            │
    └──────────────────────┬────────────────────────┘
                           │
                           ▼
    ┌───────────────────────────────────────────────┐
    │                SISTEMA WEB                    │
    │                                               │
    │  - Xestionar animais (crear, editar, eliminar)│
    │  - Ver solicitudes de adopción                │
    │  - Xestionar solicitudes                      │
    └───────────────────────────────────────────────┘


    ┌───────────────────────────────────────────────┐
    │   Refuxio / Protectora (Premium)              │
    └──────────────────────┬────────────────────────┘
                           │
                           ▼
    ┌───────────────────────────────────────────────┐
    │                SISTEMA WEB                    │
    │                                               │
    │  - Todas as funcións do plan básico           │
    │  - Solicitar promocións / anuncios            │
    │  - Consultar estatísticas                     │
    │  - Contactar con outros refuxios              │
    └───────────────────────────────────────────────┘


                ┌──────────────────────┐
                │    Administrador     │
                └──────────┬───────────┘
                           │
                           ▼
    ┌───────────────────────────────────────────────┐
    │                SISTEMA WEB                    │
    │                                               │
    │  - Xestionar usuarios                         │
    │  - Xestionar refuxios                         │
    │  - Moderar contidos                           │
    │  - Resolver incidencias                       │
    │  - Bloquear usuarios                          │
    └───────────────────────────────────────────────┘


                ┌──────────────────────┐
                │  Usuario bloqueado   │
                └──────────┬───────────┘
                           │
                           ▼
    ┌───────────────────────────────────────────────┐
    │                SISTEMA WEB                    │
    │                                               │
    │  - Acceso restrinxido                         │
    │  - Sen permisos de interacción                │
    └───────────────────────────────────────────────┘



## 3- Diagrama de Base de Datos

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

> *EXPLICACIÓN:* Neste apartado deben incluírse unha mostra representativan dos mockups da aplicación. Estes mockups deben incluír todas as vistas da aplicación, é dicir, todas as páxinas diferentes que unha persoa usuaria (de calquera tipo) vai poder ver. Tamén se debe incluír información de como navegar dunha ventá a outra.
>
> Os mockups axudan no deseño da aplicación. Poden facerse á man, cunha aplicación ou a través dunha web do estilo: diagrams Un mockup permite ver como se verá unha páxina concreta dunha aplicación web. O deseño de mockups axuda a:
>
> - Avanzar moi rápido na parte frontend: ao ter os mockups realizados, permite saber que elementos vai ter cada vista e onde colocalos.
> - Visualizar a información que vai a ser necesaria mostrar. Sabendo con que información imos traballar e sabendo a información que necesitamos mostrar, podemos organizar os datos dunha forma axeitada para gardalos na base de datos.
>
> Se temos as ideas máis claras do noso proxecto podemos sustituir os mockups por prototipos.
>
[**<-Anterior**](../../README.md)
