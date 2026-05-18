<?php
namespace controller;

use core\Request;
use core\Response;
use model\SolicitudModel;
use model\AnimalModel;
use model\UsuarioModel;
use model\vo\SolicitudVo;
use Exception;

class SolicitudController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function listarSolicitudes()
    {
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

    public function show()
    {
        try {
            $id = $_GET['id_solicitud'] ?? null;

            if (!$id) {
                $this->vista->showView("error");
                return;
            }

            $solicitud = SolicitudModel::getById((int) $id);
            $usuario = UsuarioModel::getById($solicitud->getIdUsuario());
            $animal = AnimalModel::getById($solicitud->getIdAnimal());

            if ($solicitud !== null && $usuario !== null && $animal !== null) {
                $this->vista->showView("solicitud", ['solicitud' => $solicitud, 'usuario' => $usuario, 'animal' => $animal]);
            } else {
                $this->vista->showView("error");
            }

        } catch (\Throwable $th) {
            error_log("SolicitudController->show() " . $th->getMessage());
        }
    }

    public function aceptar()
    {
        try {
            $id = $_GET['id_solicitud'] ?? null;

            if (!$id) {
                $this->vista->showView("error");
                return;
            }

            $solicitud = SolicitudModel::getById((int) $id);
            if (!$solicitud) {
                $this->vista->showView("error");
                return;
            }

            $solicitud->setEstado("Aceptada");

            if (!SolicitudModel::update($solicitud)) {
                $this->vista->showView("error_update");
            } else {
                header("Location: index.php?controller=AdopcionController&action=addAdopcion");
            }
        } catch (\Throwable $th) {
            error_log("SolicitudController->aceptar() " . $th->getMessage());
        }
    }

    public function addSolicitud()
    {
        $errores = [];

        // id_animal recibido por URL
        $id_animal = (int) ($_GET['id_animal'] ?? 0);

        // Verificar que exista el animal
        $animal = AnimalModel::getById($id_animal);

        if (!$animal) {
            $errores[] = 'Animal no válido';
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $mensaje = trim($_POST['mensaje'] ?? '');

            $nombre = trim($_POST['nombre'] ?? '');
            $apellidos = trim($_POST['apellidos'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $codigo_postal = trim($_POST['codigo_postal'] ?? '');

            $fecha_cita = $_POST['fecha_cita'] ?? null;

            $id_usuario = (int) ($_GET['id_usuario'] ?? 0);

            // Obtener id_refugio desde el animal
            $id_refugio = $animal->getIdRefugio();

            if ($nombre === '')
                $errores[] = 'Nombre vacío';

            if ($apellidos === '')
                $errores[] = 'Apellidos vacíos';

            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'Email inválido';
            }

            if ($telefono === '')
                $errores[] = 'Teléfono vacío';

            if ($direccion === '')
                $errores[] = 'Dirección vacía';

            if ($codigo_postal === '')
                $errores[] = 'Código postal vacío';

            if ($fecha_cita === null)
                $errores[] = 'Fecha de cita inválida';

            if ($id_usuario <= 0)
                $errores[] = 'Usuario inválido';

            if ($id_animal <= 0)
                $errores[] = 'Animal inválido';

            if ($id_refugio <= 0)
                $errores[] = 'Refugio inválido';

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_solicitud", $errores);
                return;
            }

            $solicitud = new SolicitudVo(
                null,
                date('Y-m-d H:i:s'),
                'Pendiente',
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

    public function store()
    {
        try {
            $this->request->validate([
                'id_usuario' => 'required|numeric',
                'id_animal' => 'required|numeric',
                'id_refugio' => 'required|numeric',
                'direccion' => 'required|string'
            ]);

            $vo = SolicitudVo::fromArray($this->request->body());
            $solicitud = SolicitudModel::add($vo);

            if (!$solicitud)
                throw new Exception("Error al procesar solicitud");
            Response::json($solicitud->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("SolicitudController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function update(int $id)
    {
        try {
            $solicitud = SolicitudModel::getById($id);
            if (!$solicitud) {
                Response::notFound();
                return;
            }

            $this->request->validate(['estado' => 'required|string']);
            $data = $this->request->body();
            $solicitud->setEstado($data['estado']);

            if (!SolicitudModel::update($solicitud))
                throw new Exception("Error al actualizar estado");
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

        if (!SolicitudModel::delete((int) $id)) {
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