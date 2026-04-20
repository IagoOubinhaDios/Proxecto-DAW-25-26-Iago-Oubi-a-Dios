<?php
use Controller\AuthController;
use core\middleware\JwtUserMiddleware;
use controller\AdopcionController;
use controller\AnimalController;
use controller\AnimalEnfermedadController;
use controller\ComentarioController;
use controller\EnfermedadController;
use controller\FavoritoController;
use controller\HistorialEstadoController;
use controller\MensajeController;
use controller\NotificacionController;
use controller\RefugioController;
use controller\SolicitudController;
use controller\UsuarioController;
use core\Router;

// --- USUARIOS ---
$router->get('/usuarios', [UsuarioController::class, 'index'], [JwtUserMiddleware::class]); // Solo admin
$router->get('/usuarios/{id_usuario}', [UsuarioController::class, 'show'], [JwtUserMiddleware::class]);
$router->post('/usuarios', [UsuarioController::class, 'store']); // Registro
$router->put('/usuarios/{id_usuario}', [UsuarioController::class, 'update'], [JwtUserMiddleware::class]);
$router->delete('/usuarios/{id_usuario}', [UsuarioController::class, 'destroy'], [JwtUserMiddleware::class]);

// Favoritos del usuario
$router->get('/usuarios/{id_usuario}/favoritos', [FavoritoController::class, 'index_usuario'], [JwtUserMiddleware::class]);
$router->post('/usuarios/{id_usuario}/favoritos', [FavoritoController::class, 'store'], [JwtUserMiddleware::class]);
$router->delete('/usuarios/{id_usuario}/favoritos/{id_animal}', [FavoritoController::class, 'destroy'], [JwtUserMiddleware::class]);

// --- REFUGIOS ---
$router->get('/refugios', [RefugioController::class, 'index']);
$router->get('/refugios/{id_refugio}', [RefugioController::class, 'show']);
$router->post('/refugios', [RefugioController::class, 'store']); 
$router->put('/refugios/{id_refugio}', [RefugioController::class, 'update'], [JwtUserMiddleware::class]);
$router->delete('/refugios/{id_refugio}', [RefugioController::class, 'destroy'], [JwtUserMiddleware::class]);

// Mensajes recibidos por el refugio
$router->get('/refugios/{id_refugio}/mensajes', [MensajeController::class, 'index_refugio'], [JwtUserMiddleware::class]);

// --- ANIMALES ---
$router->get('/animales', [AnimalController::class, 'index']);
$router->get('/animales/{id_animal}', [AnimalController::class, 'show']);
$router->get('/refugios/{id_refugio}/animales', [AnimalController::class, 'show_refugio']);
$router->post('/refugios/{id_refugio}/animales', [AnimalController::class, 'store'], [JwtUserMiddleware::class]);
$router->put('/animales/{id_animal}', [AnimalController::class, 'update'], [JwtUserMiddleware::class]);
$router->delete('/animales/{id_animal}', [AnimalController::class, 'destroy'], [JwtUserMiddleware::class]);

// Historial de estados y Comentarios del animal
$router->get('/animales/{id_animal}/historial', [HistorialEstadoController::class, 'show_animal']);
$router->get('/animales/{id_animal}/comentarios', [ComentarioController::class, 'index_animal']);
$router->post('/animales/{id_animal}/comentarios', [ComentarioController::class, 'store'], [JwtUserMiddleware::class]);

// Salud (Enfermedades)
$router->get('/animales/{id_animal}/enfermedades', [AnimalEnfermedadController::class, 'show_animal']);
$router->post('/animales/{id_animal}/enfermedades', [AnimalEnfermedadController::class, 'store'], [JwtUserMiddleware::class]);

// --- SOLICITUDES DE ADOPCIÓN ---
$router->get('/solicitudes', [SolicitudController::class, 'index'], [JwtUserMiddleware::class]); // Admin o Refugio
$router->get('/usuarios/{id_usuario}/solicitudes', [SolicitudController::class, 'index_usuario'], [JwtUserMiddleware::class]);
$router->post('/solicitudes', [SolicitudController::class, 'store'], [JwtUserMiddleware::class]);
$router->put('/solicitudes/{id_solicitud}', [SolicitudController::class, 'update'], [JwtUserMiddleware::class]);

// --- ADOPCIONES (Finalizadas) ---
$router->get('/adopciones', [AdopcionController::class, 'index'], [JwtUserMiddleware::class]);
$router->post('/adopciones', [AdopcionController::class, 'store'], [JwtUserMiddleware::class]);

// --- NOTIFICACIONES ---
$router->get('/usuarios/{id_usuario}/notificaciones', [NotificacionController::class, 'index_usuario'], [JwtUserMiddleware::class]);
$router->put('/notificaciones/{id_notificacion}/leida', [NotificacionController::class, 'markAsRead'], [JwtUserMiddleware::class]);

// --- MANTENIMIENTO MAESTRO (Enfermedades) ---
$router->get('/enfermedades', [EnfermedadController::class, 'index']);
$router->post('/enfermedades', [EnfermedadController::class, 'store'], [JwtUserMiddleware::class]);

$router->post('/login', [AuthController::class, 'login']);
$router->post('/register', [AuthController::class, 'register']);
$router->get('/autenticado', [AuthController::class, 'validateToken']);