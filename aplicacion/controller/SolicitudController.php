<?php
namespace controller;

use core\Request;
use core\Response;
use model\SolicitudModel;
use model\vo\SolicitudVo;
use Exception;

class SolicitudController extends Controller
{
    private Request $request;

    public function __construct() {
        parent::__construct();
        $this->request = new Request();
    }

    public function listarSolicitudes(){
        try {
            $idRefugio = $_GET['id_refugio'] ?? null;
            if (isset($idRefugio)) {
                $registros = SolicitudModel::getByIdRefugio($idRefugio);
                if (isset($registros)) {
                    $this->vista->showView('lista_solicitudes', $registros);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("SolicitudController->listarSolicitudes() " . $th->getMessage());
            // Response::serverError();
        }
    }

    public function addSolicitud() {
    $errores = [];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {

        $estado = trim($_POST['estado'] ?? '');
        $mensaje = trim($_POST['mensaje'] ?? '');

        $nombre = trim($_POST['nombre'] ?? '');
        $apellidos = trim($_POST['apellidos'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $telefono = trim($_POST['telefono'] ?? '');
        $direccion = trim($_POST['direccion'] ?? '');
        $codigo_postal = trim($_POST['codigo_postal'] ?? '');

        $fecha_cita = $_POST['fecha_cita'] ?? null;

        $id_usuario = (int)($_POST['id_usuario'] ?? 0);
        $id_animal = (int)($_POST['id_animal'] ?? 0);
        $id_refugio = (int)($_POST['id_refugio'] ?? 0);

        if ($estado === '') $errores[] = 'Estado vacío';
        if ($nombre === '') $errores[] = 'Nombre vacío';
        if ($apellidos === '') $errores[] = 'Apellidos vacíos';
        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errores[] = 'Email inválido';
        }
        if ($telefono === '') $errores[] = 'Teléfono vacío';
        if ($direccion === '') $errores[] = 'Dirección vacía';
        if ($codigo_postal === '') $errores[] = 'Código postal vacío';
        if ($fecha_cita === null) $errores[] = 'Fecha de cita inválida';

        if ($id_usuario <= 0) $errores[] = 'Usuario inválido';
        if ($id_animal <= 0) $errores[] = 'Animal inválido';
        if ($id_refugio <= 0) $errores[] = 'Refugio inválido';

        if (!empty($errores)) {
            $this->vista->showView("formulario_add_solicitud", $errores);
            return;
        }

        $solicitud = new SolicitudVo(
            null,
            date('Y-m-d H:i:s'),
            $estado,
            $mensaje,
            $nombre,
            $apellidos,
            $email,
            $telefono,
            $direccion,
            $codigo_postal,
            date('Y-m-d H:i:s', strtotime($fecha_cita)),
            $id_usuario,
            $id_animal,
            $id_refugio
        );

        if (!SolicitudModel::add($solicitud)) {
            $this->vista->showView("error_add");
        } else {
            $this->vista->showView("add_ok", ["Solicitud"]);
        }

    } else {
        $this->vista->showView("formulario_add_solicitud", []);
    }
}

    public function store() {
        try {
            $this->request->validate([
                'id_usuario' => 'required|numeric',
                'id_animal' => 'required|numeric',
                'id_refugio' => 'required|numeric',
                'direccion' => 'required|string'
            ]);
            
            $vo = SolicitudVo::fromArray($this->request->body());
            $solicitud = SolicitudModel::add($vo);
            
            if (!$solicitud) throw new Exception("Error al procesar solicitud");
            Response::json($solicitud->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("SolicitudController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function update(int $id) {
        try {
            $solicitud = SolicitudModel::getById($id);
            if (!$solicitud) {
                Response::notFound();
                return;
            }
            
            $this->request->validate(['estado' => 'required|string']);
            $data = $this->request->body();
            $solicitud->setEstado($data['estado']);
            
            if (!SolicitudModel::update($solicitud)) throw new Exception("Error al actualizar estado");
            Response::json($solicitud->toArray(), 200);
        } catch (\Throwable $th) {
            error_log("SolicitudController->update() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function deleteSolicitud()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de solicitud inválido"]
            );
            return;
        }

        if (!SolicitudModel::delete((int)$id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la solicitud"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Solicitud"]
            );
        }
    }
}