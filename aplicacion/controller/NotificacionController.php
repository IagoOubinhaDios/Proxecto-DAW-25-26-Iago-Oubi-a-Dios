<?php
namespace controller;

use core\Response;
use core\Request;
use model\NotificacionModel;
use Exception;

class NotificacionController extends Controller
{

    private Request $request;

    public function __construct() {
        parent::__construct();
        $this->request = new Request();
    }

    public function index_usuario(int $idUsuario) {
        try {
            $notificaciones = NotificacionModel::getByUsuario($idUsuario);
            Response::json(array_map(fn($n) => $n->toArray(), $notificaciones), 200);
        } catch (\Throwable $th) {
            error_log("NotificacionController->index_usuario() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function markAsRead(int $idNotificacion) {
        try {
            $notificacion = NotificacionModel::getById($idNotificacion);
            if (!$notificacion) {
                Response::notFound();
                return;
            }
            $notificacion->setLeida(true);
            if (!NotificacionModel::update($notificacion)) {
                throw new Exception("No se pudo marcar como leída");
            }
            Response::json($notificacion->toArray(), 200);
        } catch (\Throwable $th) {
            error_log("NotificacionController->markAsRead() " . $th->getMessage());
            Response::serverError();
        }
    }
}