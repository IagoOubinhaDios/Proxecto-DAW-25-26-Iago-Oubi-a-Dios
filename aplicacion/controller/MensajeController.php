<?php

namespace controller;

use core\Request;
use core\Response;
use model\MensajeModel;
use model\UsuarioModel;
use model\vo\MensajeVo;
use Exception;

class MensajeController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();

        $this->request = new Request();
    }

    /*
    |--------------------------------------------------------------------------
    | LISTADO
    |--------------------------------------------------------------------------
    */

    public function index(int $id_usuario)
    {
        try {

            $registros =
                MensajeModel::getByUsuarioRecibe(
                    $id_usuario
                );

            $this->vista->showView(
                'lista_mensajes',
                $registros
            );

        } catch (\Throwable $th) {

            error_log(
                "MensajeController->index() "
                . $th->getMessage()
            );

            $this->vista->showView(
                'error_lista'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | SHOW
    |--------------------------------------------------------------------------
    */

    public function show(int $id)
    {
        try {

            $mensaje = MensajeModel::get($id);

            if (!$mensaje) {

                $this->vista->showView(
                    'error_show'
                );

                return;
            }

            /*
            |----------------------------------------------------------
            | Usuario que manda
            |----------------------------------------------------------
            */

            $usuarioManda = UsuarioModel::get(
                $mensaje->getIdUsuarioManda()
            );

            /*
            |----------------------------------------------------------
            | Usuario que recibe
            |----------------------------------------------------------
            */

            $usuarioRecibe = UsuarioModel::get(
                $mensaje->getIdUsuarioRecibe()
            );

            $this->vista->showView(
                'mensaje',
                [
                    'mensaje' => $mensaje,
                    'usuario_manda' => $usuarioManda,
                    'usuario_recibe' => $usuarioRecibe
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "MensajeController->show() "
                . $th->getMessage()
            );

            $this->vista->showView(
                'error_show'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STORE API
    |--------------------------------------------------------------------------
    */

    public function store()
    {
        try {

            $this->request->validate([
                'contenido' => 'required|string',
                'id_usuario_recibe' => 'required|numeric'
            ]);

            if (!isset($_SESSION['usuario'])) {
                Response::notFound();
                return;
            }

            $data = $this->request->body();

            $mensaje = new MensajeVo(
                null,
                $data['contenido'],
                date('Y-m-d H:i:s'),
                $_SESSION['usuario']['id_usuario'],
                (int) $data['id_usuario_recibe']
            );

            $mensaje =
                MensajeModel::add($mensaje);

            if (!$mensaje) {

                throw new Exception(
                    "Error al enviar mensaje"
                );
            }

            Response::json(
                $mensaje->toArray(),
                201
            );

        } catch (\Throwable $th) {

            error_log(
                "MensajeController->store() "
                . $th->getMessage()
            );

            Response::serverError();
        }
    }

    /*
    |--------------------------------------------------------------------------
    | FORMULARIO + ADD
    |--------------------------------------------------------------------------
    */

    public function add(int $id_usuario)
    {
        $errores = [];

        $idUsuarioManda = (int) $_SESSION['usuario']['id'];
        $usuarioRecibe = UsuarioModel::get($id_usuario);
        if (!$usuarioRecibe) {
            $this->vista->showView(
                "error_add"
            );
            return;
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $contenido = trim(
                $_POST['contenido'] ?? ''
            );

            if ($contenido === '') {

                $errores[] =
                    'Contenido vacío';
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario_add_mensaje",
                    [
                        'usuario_recibe' =>
                            $usuarioRecibe,

                        'errores' =>
                            $errores
                    ]
                );

                return;
            }

            $mensaje = new MensajeVo(
                null,
                $contenido,
                date('Y-m-d H:i:s'),
                $idUsuarioManda,
                $id_usuario
            );

            if (!MensajeModel::add($mensaje)) {

                $this->vista->showView(
                    "error_add"
                );

            } else {

                header(
                    "Location: /mensajes/" . $id_usuario
                );

                exit();
            }

        } else {

            $this->vista->showView(
                "formulario_add_mensaje",
                [
                    'usuario_recibe' =>
                        $usuarioRecibe
                ]
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DELETE
    |--------------------------------------------------------------------------
    */

    public function destroy(int $id)
    {
        try {

            if (
                !MensajeModel::delete($id)
            ) {

                $this->vista->showView(
                    "error_delete",
                    [
                        "No se pudo eliminar el mensaje"
                    ]
                );

            }

        } catch (\Throwable $th) {

            error_log(
                "MensajeController->destroy() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "error_delete"
            );
        }
    }
}