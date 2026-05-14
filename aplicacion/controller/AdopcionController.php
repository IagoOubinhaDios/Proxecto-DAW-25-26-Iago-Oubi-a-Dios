<?php
namespace controller;

use core\Request;
use core\Response;
use model\AdopcionModel;
use model\vo\AdopcionVo;

class AdopcionController extends Controller
{
    private Request $request;

    public function __construct() {
        parent::__construct();
        $this->request = new Request();
    }

    public function index() 
    {
        try {

            $filters = [
                'id_animal' => $_GET['id_animal'] ?? null,
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'id_usuario' => $_GET['id_usuario'] ?? null,
                'fecha' => $_GET['fecha'] ?? null,
            ];

            $adopciones = AdopcionModel::getFilter($filters);

            if ($adopciones !== null) {
                $this->vista->showView("lista_adopciones", $adopciones);
            } else {
                $this->vista->showView("error_lista", $adopciones);
            }

        } catch (\Throwable $th) {
            error_log("AdopcionController->index() " . $th->getMessage());
        }
    }

    public function store() {
        try {
            $this->request->validate([
                'id_usuario' => 'required|numeric',
                'id_animal' => 'required|numeric',
                'id_solicitud' => 'required|numeric'
            ]);
            $adopcion = AdopcionModel::add(AdopcionVo::fromArray($this->request->body()));
            Response::json($adopcion->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("AdopcionController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function addAdopcion()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $fecha_adopcion = trim($_POST['fecha_adopcion'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');
            $id_usuario = trim($_POST['id_usuario'] ?? '');
            $id_animal = trim($_POST['id_animal'] ?? '');
            $id_refugio = trim($_POST['id_refugio'] ?? '');
            $id_solicitud = trim($_POST['id_solicitud'] ?? '');

            if ($fecha_adopcion === '') {
                $errores[] = 'Fecha adopción vacía';
            }

            if ($id_usuario === '' || !is_numeric($id_usuario)) {
                $errores[] = 'ID usuario inválido';
            }

            if ($id_animal === '' || !is_numeric($id_animal)) {
                $errores[] = 'ID animal inválido';
            }

            if ($id_refugio === '' || !is_numeric($id_refugio)) {
                $errores[] = 'ID refugio inválido';
            }

            if ($id_solicitud === '' || !is_numeric($id_solicitud)) {
                $errores[] = 'ID solicitud inválido';
            }

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_adopcion", $errores);
                return;
            }

            $adopcion = new AdopcionVo(
                null,
                $fecha_adopcion,
                $observaciones,
                $id_usuario,
                $id_animal,
                $id_refugio,
                $id_solicitud
            );

            if (!AdopcionModel::add($adopcion)) {
                $this->vista->showView("error_add");
            } else {
                $this->vista->showView("add_ok", ["Adopción"]);
            }

        } else {
            $this->vista->showView("formulario_add_adopcion");
        }
    }

    public function deleteAdopcion()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de adopcion inválido"]
            );
            return;
        }

        if (!AdopcionModel::delete((int)$id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la adopcion"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Adopcion"]
            );
        }
    }
    
}