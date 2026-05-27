<?php

namespace controller;

use core\Request;
use core\Response;
use model\MensajeModel;
use model\RefugioModel;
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

    public function index()
    {
        try {

            $idUsuario = $_GET['id_usuario'] ?? null;

            if ($idUsuario) {

                $registros = MensajeModel::getByUsuarioRecibe(
                    (int) $idUsuario
                );

                $this->vista->showView(
                    'lista_mensajes',
                    $registros
                );

            } else {

                $this->vista->showView('error_lista');
            }

        } catch (\Throwable $th) {

            error_log(
                "MensajeController->index() "
                . $th->getMessage()
            );

            $this->vista->showView('error_lista');
        }
    }

    public function store()
    {
        try {

            $this->request->validate([
                'contenido' => 'required|string',
                'id_usuario_manda' => 'required|numeric',
                'id_usuario_recibe' => 'required|numeric'
            ]);

            $data = $this->request->body();

            $mensaje = MensajeModel::add(
                MensajeVo::fromArray($data)
            );

            if (!$mensaje) {
                throw new Exception("Error al enviar mensaje");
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

    // public function addMensaje()
    // {
    //     $errores = [];

    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //         $idUsuarioManda = (int)(
    //             $_POST['id_usuario_manda'] ?? 0
    //         );

    //         $idUsuarioRecibe = (int)(
    //             $_POST['id_usuario_recibe'] ?? 0
    //         );

    //     } else {

    //         $idUsuarioManda = (int)(
    //             $_GET['id_usuario_manda'] ?? 0
    //         );

    //         $idUsuarioRecibe = (int)(
    //             $_GET['id_usuario_recibe'] ?? 0
    //         );
    //     }

    //     if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    //         $contenido = trim(
    //             $_POST['contenido'] ?? ''
    //         );

    //         if ($contenido === '') {
    //             $errores[] = 'Contenido vacío';
    //         }

    //         if ($idUsuarioManda <= 0) {
    //             $errores[] = 'Usuario que manda inválido';
    //         }

    //         if ($idUsuarioRecibe <= 0) {
    //             $errores[] = 'Usuario que recibe inválido';
    //         }

    //         if (!empty($errores)) {

    //             $this->vista->showView(
    //                 "formulario_add_mensaje",
    //                 ['errores' => $errores]
    //             );

    //             return;
    //         }

    //         $mensaje = new MensajeVo(
    //             null,
    //             $contenido,
    //             date('Y-m-d H:i:s'),
    //             $idUsuarioManda,
    //             $idUsuarioRecibe
    //         );

    //         if (!MensajeModel::add($mensaje)) {

    //             $this->vista->showView("error_add");

    //         } else {

    //             $this->vista->showView(
    //                 "add_ok",
    //                 ["Mensaje"]
    //             );
    //         }

    //     } else {

    //         $this->vista->showView(
    //             "formulario_add_mensaje",
    //             [
    //                 'id_usuario_manda' => $idUsuarioManda,
    //                 'id_usuario_recibe' => $idUsuarioRecibe
    //             ]
    //         );
    //     }
    // }

    public function addMensaje()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $idUsuarioManda = (int) (
                $_POST['id_usuario_manda'] ?? 0
            );

            $idRefugio = (int) (
                $_POST['id_refugio'] ?? 0
            );

        } else {

            $idUsuarioManda = (int) (
                $_GET['id_usuario_manda'] ?? 0
            );

            $idRefugio = (int) (
                $_GET['id_refugio'] ?? 0
            );
        }

        /*
         * Buscar refugio
         */
        $refugio = RefugioModel::getById(
            $idRefugio
        );

        if (!$refugio) {

            $this->vista->showView(
                "error_add"
            );

            return;
        }

        /*
         * Buscar usuario asociado al refugio
         */
        $usuarioRecibe = UsuarioModel::getByIdRefugio(
            $idRefugio
        );

        if (!$usuarioRecibe) {

            $this->vista->showView(
                "error_add"
            );

            return;
        }

        $idUsuarioRecibe =
            $usuarioRecibe->getIdUsuario();

        /*
         * POST
         */
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $contenido = trim(
                $_POST['contenido'] ?? ''
            );

            if ($contenido === '') {

                $errores[] =
                    'Contenido vacío';
            }

            if ($idUsuarioManda <= 0) {

                $errores[] =
                    'Usuario inválido';
            }

            if ($idRefugio <= 0) {

                $errores[] =
                    'Refugio inválido';
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario_add_mensaje",
                    [
                        'id_usuario_manda' =>
                            $idUsuarioManda,

                        'id_usuario_recibe' =>
                            $idUsuarioRecibe,

                        'id_refugio' =>
                            $idRefugio,

                        'usuario_recibe' =>
                            $usuarioRecibe,

                        'errores' =>
                            $errores
                    ]
                );

                return;
            }

            /*
             * Crear mensaje
             */
            $mensaje = new MensajeVo(
                null,
                $contenido,
                date('Y-m-d H:i:s'),
                $idUsuarioManda,
                $idUsuarioRecibe
            );

            /*
             * Guardar
             */
            if (!MensajeModel::add($mensaje)) {

                $this->vista->showView(
                    "error_add"
                );

            } else {

                $this->vista->showView(
                    "add_ok",
                    ["Mensaje"]
                );
            }

        } else {

            /*
             * GET -> mostrar formulario
             */
            $this->vista->showView(
                "formulario_add_mensaje",
                [
                    'id_usuario_manda' =>
                        $idUsuarioManda,

                    'id_usuario_recibe' =>
                        $idUsuarioRecibe,

                    'id_refugio' =>
                        $idRefugio,

                    'usuario_recibe' =>
                        $usuarioRecibe
                ]
            );
        }
    }

    public function deleteMensaje()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {

            $this->vista->showView(
                "error_delete",
                ["ID de mensaje inválido"]
            );

            return;
        }

        if (!MensajeModel::delete((int) $id)) {

            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar el mensaje"]
            );

        } else {

            $this->vista->showView(
                "delete_ok",
                ["Mensaje"]
            );
        }
    }
}