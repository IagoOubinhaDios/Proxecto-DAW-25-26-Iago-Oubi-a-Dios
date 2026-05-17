<?php
namespace controller;

use core\Request;
use core\Response;
use model\RefugioModel;
use model\vo\RefugioVo;
use Exception;

class RefugioController extends Controller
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
            $filters = [
                'id_refugio' => $_GET['id'] ?? null,
                'nombre' => $_GET['nombre'] ?? null,
                'ciudad' => $_GET['ciudad'] ?? null,
                'provincia' => $_GET['provincia'] ?? null,
                'comunidad' => $_GET['comunidad'] ?? null
            ];

            $refugios = RefugioModel::getFilter($filters);
            if ($refugios !== null) {
                $this->vista->showView("lista_refugios", $refugios);
            } else {
                $this->vista->showView("error_lista", []);
            }
        } catch (\Throwable $th) {
            error_log("RefugioController->index() " . $th->getMessage());
        }
    }

    public function show()
    {

        try {

            $id = $_GET['id'] ?? null;

            if (!$id) {
                $this->vista->showView("error");
                return;
            }

            $data = RefugioModel::getById((int) $id);

            if ($data !== null) {
                $this->vista->showView("refugio", [$data]);
            } else {
                $this->vista->showView("error");
            }

        } catch (\Throwable $th) {
            error_log("RefugioController->show() " . $th->getMessage());
        }
    }

    public function update()
    {
        try {
            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $ciudad = trim($_POST['ciudad'] ?? '');
            $provincia = trim($_POST['provincia'] ?? '');
            $comunidad = trim($_POST['comunidad'] ?? '');
            $tipo_plan = trim($_POST['tipo_plan'] ?? '');

            $refugio = new RefugioVo();
            $refugio->setIdRefugio((int) $_POST['id_refugio'])
                ->setNombre($nombre)
                ->setDescripcion($descripcion)
                ->setEmail($email)
                ->setTelefono($telefono)
                ->setDireccion($direccion)
                ->setCiudad($ciudad)
                ->setProvincia($provincia)
                ->setComunidad($comunidad)
                ->setTipoPlan($tipo_plan);

            $ok = RefugioModel::update($refugio);

            if ($ok) {
                $refugio = RefugioModel::getById((int) $_POST['id_refugio']);
                $this->vista->showView("refugio", [$refugio]);
            } else {
                $this->vista->showView("error");
            }

        } catch (\Throwable $th) {
            error_log("RefugioController->update() " . $th->getMessage());
        }
    }

    public function addRefugio()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $email = trim($_POST['email'] ?? '');
            $telefono = trim($_POST['telefono'] ?? '');
            $direccion = trim($_POST['direccion'] ?? '');
            $ciudad = trim($_POST['ciudad'] ?? '');
            $provincia = trim($_POST['provincia'] ?? '');
            $comunidad = trim($_POST['comunidad'] ?? '');
            $tipo_plan = trim($_POST['tipo_plan'] ?? '');

            if ($nombre === '')
                $errores[] = 'Nombre vacío';
            if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errores[] = 'Email inválido';
            }
            if ($direccion === '')
                $errores[] = 'Dirección vacía';
            if ($ciudad === '')
                $errores[] = 'Ciudad vacía';
            if ($provincia === '')
                $errores[] = 'Provincia vacía';
            if ($comunidad === '')
                $errores[] = 'Comunidad vacía';
            if ($tipo_plan === '')
                $errores[] = 'Tipo de plan vacío';

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_refugio", $errores);
                return;
            }

            $refugio = new RefugioVo(
                null,
                $nombre,
                $descripcion,
                $email,
                $telefono,
                $direccion,
                $ciudad,
                $provincia,
                $comunidad,
                $tipo_plan,
                date('Y-m-d H:i:s')
            );

            if (!RefugioModel::add($refugio)) {
                $this->vista->showView("error_add");
            } else {
                $this->vista->showView("add_ok", ["Refugio"]);
            }

        } else {
            $this->vista->showView("formulario_add_refugio");
        }
    }

    public function deleteRefugio()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de refugio inválido"]
            );
            return;
        }

        if (!RefugioModel::delete((int) $id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la refugio"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Refugio"]
            );
        }
    }
}