<?php
namespace controller;

use core\Request;
use core\Response;
use model\MensajeModel;
use model\RefugioModel;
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

    public function index_refugio(int $idRefugio)
    {
        try {
            $mensajes = MensajeModel::getByRefugio($idRefugio);
            $json = array_map(fn($m) => $m->toArray(), $mensajes);
            Response::json($json, 200);
        } catch (\Throwable $th) {
            error_log("MensajeController->index_refugio() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function index()
    {
        try {
            $idRefugio = $_GET['id_refugio'] ?? null;
            if (isset($idRefugio)) {
                $registros = MensajeModel::getByRefugio($idRefugio);
                if (isset($registros)) {
                    $this->vista->showView('lista_mensajes', $registros);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("MensajeController->listarMensajes() " . $th->getMessage());
            // Response::serverError();
        }
    }

    public function store()
    {
        try {
            $this->request->validate([
                'contenido' => 'required|string',
                'id_usuario' => 'required|numeric',
                'id_refugio' => 'required|numeric'
            ]);
            $data = $this->request->body();
            $mensaje = MensajeModel::add(MensajeVo::fromArray($data));
            if (!$mensaje)
                throw new Exception("Error al enviar mensaje");
            Response::json($mensaje->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("MensajeController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function addMensaje()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $id_refugio = (int) ($_POST['id_refugio'] ?? 0);
            $id_usuario = (int) ($_POST['id_usuario'] ?? 0);
        } else {
            $id_refugio = (int) ($_GET['id_refugio'] ?? 0);
            $id_usuario = (int) ($_GET['id_usuario'] ?? 0);
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $contenido = trim($_POST['contenido'] ?? '');

            if ($contenido === '')
                $errores[] = 'Contenido vacío';
            if ($id_usuario <= 0)
                $errores[] = 'Usuario inválido';
            if ($id_refugio <= 0)
                $errores[] = 'Refugio inválido';


            $refugio = RefugioModel::getById($id_refugio);

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_mensaje", ['refugio' => $refugio, 'errores' => $errores]);
                return;
            }

            $mensaje = new MensajeVo(
                null,
                $contenido,
                date('Y-m-d H:i:s'),
                $id_usuario,
                $id_refugio
            );

            if (!MensajeModel::add($mensaje)) {
                $this->vista->showView("error_add");
            } else {
                $this->vista->showView("add_ok", ["Mensaje"]);
            }

        } else {
            $refugio = RefugioModel::getById((int) $id_refugio);
            $this->vista->showView("formulario_add_mensaje", ['refugio' => $refugio]);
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
                ["No se pudo eliminar la mensaje"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Mensaje"]
            );
        }
    }
}