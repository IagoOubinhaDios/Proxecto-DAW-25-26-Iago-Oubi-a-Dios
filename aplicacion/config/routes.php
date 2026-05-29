<?php
use controller\AuthController;
use core\middleware\JwtUserMiddleware;
use controller\AdopcionController;
use controller\AnimalController;
use controller\AnimalEnfermedadController;
use controller\ComentarioController;
use controller\EnfermedadController;
use controller\FavoritoController;
use controller\HistorialEstadoController;
use controller\MensajeController;
use controller\RefugioController;
use controller\UsuarioController;
use core\Router;

// --- USUARIOS ---

$router->get(
    '/usuarios',
    [UsuarioController::class, 'index'], [JwtUserMiddleware::class]
);

$router->get(
    '/usuarios/add',
    [UsuarioController::class, 'add']
);

$router->post(
    '/usuarios/add',
    [UsuarioController::class, 'add']
);

$router->get(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'show']
);

$router->put(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'update']
);

$router->post(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'update']
);

$router->delete(
    '/usuarios/{id_usuario}',
    [UsuarioController::class, 'destroy']
);


// Favoritos del usuario
// --- FAVORITOS ---

// API
$router->get(
    '/usuarios/{id_usuario}/favoritos',
    [FavoritoController::class, 'index_usuario']
);

$router->post(
    '/usuarios/{id_usuario}/favoritos',
    [FavoritoController::class, 'store']
);

$router->delete(
    '/usuarios/{id_usuario}/favoritos/{id_animal}',
    [FavoritoController::class, 'destroy']
);

// Views
$router->get(
    '/favoritos',
    [FavoritoController::class, 'index']
);

$router->post(
    '/animales/{id_animal}/favorito',
    [FavoritoController::class, 'addFavorito']
);

$router->delete(
    '/animales/{id_animal}/favorito',
    [FavoritoController::class, 'deleteFavorito']
);

// --- REFUGIOS ---
$router->get('/refugios', [RefugioController::class, 'index']);
$router->get('/refugios/{id_refugio}', [RefugioController::class, 'show']);
$router->post('/refugios', [RefugioController::class, 'store']);
$router->put('/refugios/{id_refugio}', [RefugioController::class, 'update']);
$router->delete('/refugios/{id_refugio}', [RefugioController::class, 'destroy']);

// --- MENSAJES ---
$router->get(
    '/mensajes/{id_usuario}',
    [MensajeController::class, 'index']
);

$router->get(
    '/mensajes/show/{id}',
    [MensajeController::class, 'show']
);

$router->get(
    '/usuarios/{id_usuario}/mensajes/add',
    [MensajeController::class, 'add']
);

$router->post(
    '/usuarios/{id_usuario}/mensajes/add',
    [MensajeController::class, 'add']
);

$router->post(
    '/mensajes',
    [MensajeController::class, 'store']
);

$router->delete(
    '/mensajes/{id}',
    [MensajeController::class, 'destroy']
);

// --- ANIMALES ---
$router->get('/animales', [AnimalController::class, 'index']);
$router->get('/animales/create', [AnimalController::class, 'create']);
$router->get('/animales/{id_animal}', [AnimalController::class, 'show']);
$router->get('/refugios/{id_refugio}/animales', [AnimalController::class, 'show_refugio']);
$router->post('/refugios/{id_refugio}/animales', [AnimalController::class, 'store']);
$router->put('/animales/{id_animal}', [AnimalController::class, 'update']);
$router->delete('/animales/{id_animal}', [AnimalController::class, 'destroy']);

// Historial de estados
$router->get('/animales/{id_animal}/historial', [HistorialEstadoController::class, 'show_animal']);

// --- COMENTARIOS ---
$router->get('/animales/{id_animal}/comentarios', [ComentarioController::class, 'index_animal']);
$router->get('/comentarios/{id_comentario}', [ComentarioController::class, 'show']);

$router->get('/comentarios/add', [ComentarioController::class, 'addComentario']);
$router->post('/animales/{id_animal}/comentarios', [ComentarioController::class, 'store']);

$router->put('/comentarios/{id_comentario}', [ComentarioController::class, 'update']);
$router->delete('/comentarios/{id_comentario}', [ComentarioController::class, 'destroy']);


// --- ENFERMEDADES ---
$router->get('/enfermedades', [EnfermedadController::class, 'index']);
$router->get('/enfermedades/add',[EnfermedadController::class, 'addEnfermedad']);
$router->get('/enfermedades/{id}', [EnfermedadController::class, 'show']);
$router->post('/enfermedades', [EnfermedadController::class, 'store']);
$router->patch('/enfermedades/{id}', [EnfermedadController::class, 'update']);
$router->delete('/enfermedades/{id}', [EnfermedadController::class, 'destroy']);


// --- ENFERMEDADES DE UN ANIMAL ---
$router->get(
    '/animales/{id_animal}/enfermedades',
    [AnimalEnfermedadController::class, 'index']
);

$router->get(
    '/animales/{id_animal}/enfermedades/add',
    [AnimalEnfermedadController::class, 'add']
);

$router->post(
    '/animales/{id_animal}/enfermedades',
    [AnimalEnfermedadController::class, 'store']
);

$router->delete(
    '/animales/{id_animal}/enfermedades/{id_enfermedad}',
    [AnimalEnfermedadController::class, 'destroy']
);

// --- ADOPCIONES ---
$router->get(
    '/adopciones',
    [AdopcionController::class, 'index']
);

$router->get(
    '/adopciones/{id}',
    [AdopcionController::class, 'show']
);

$router->get(
    '/adopciones/create/{id_animal}',
    [AdopcionController::class, 'create']
);

$router->post(
    '/adopciones',
    [AdopcionController::class, 'store']
);

$router->patch(
    '/adopciones/{id}/estado/{id_estado}',
    [AdopcionController::class, 'update']
);

$router->delete(
    '/adopciones/{id}',
    [AdopcionController::class, 'delete']
);

$router->get(
    '/refugios/{id_refugio}/adopciones',
    [AdopcionController::class, 'listarAdopcionesRefugio']
);

$router->get(
    '/animales/{id_animal}/adopciones',
    [AdopcionController::class, 'listarAdopcionesAnimal']
);

$router->get('/login', [AuthController::class, 'showLogin']);
$router->post('/login', [AuthController::class, 'login']);
$router->post('/logout', [AuthController::class, 'logout']);
$router->get('/autenticado', [AuthController::class, 'validateToken']);