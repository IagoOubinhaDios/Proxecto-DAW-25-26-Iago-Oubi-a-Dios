<?php
namespace controller;

use core\Response;
use core\Request;
use model\NotificacionModel;
use model\vo\NotificacionVo;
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

    public function listarNotificaciones(){
        try {
            $idUsuario = $_GET['id_usuario'] ?? null;
            if (isset($idUsuario)) {
                $registros = NotificacionModel::getByUsuario($idUsuario);
                if (isset($registros)) {
                    $this->vista->showView('lista_notificaciones', $registros);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("NotificacionController->listarNotificaciones() " . $th->getMessage());
            // Response::serverError();
        }
    }

    public function addNotificacion()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $tipo = trim($_POST['tipo'] ?? '');
            $mensaje = trim($_POST['mensaje'] ?? '');
            $leida = $_POST['leida'] ?? null;
            $fecha = trim($_POST['fecha'] ?? '');
            $id_usuario = trim($_POST['id_usuario'] ?? '');

            if ($tipo === '') {
                $errores[] = 'Tipo vacío';
            }

            if ($mensaje === '') {
                $errores[] = 'Mensaje vacío';
            }

            if ($leida=== '1') {
                $leida = true;
            } elseif ($leida === '0') {
                $leida = false;
            } else {
                $errores[] = 'Valor de leída inválido';
            }

            if ($fecha === '') {
                $errores[] = 'Fecha vacía';
            }

            if ($id_usuario === '' || !is_numeric($id_usuario)) {
                $errores[] = 'ID usuario inválido';
            }

            // Añadir hora automática
            if ($fecha !== '') {
                $fecha .= ' 00:00:00';
            }

            if (!empty($errores)) {

                $this->vista->showView("formulario_add_notificacion", $errores);
                return;
            }

            $notificacion = new NotificacionVo(
                null,
                $tipo,
                $mensaje,
                $leida,
                $fecha,
                $id_usuario
            );

            if (!NotificacionModel::add($notificacion)) {

                $this->vista->showView("error_add");

            } else {

                $this->vista->showView("add_ok", ["Notificación"]);
            }

        } else {

            $this->vista->showView("formulario_add_notificacion");
        }
    }

    public function deleteNotificacion()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de notificación inválido"]
            );
            return;
        }

        if (!NotificacionModel::delete((int)$id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la notificación"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Notificación"]
            );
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