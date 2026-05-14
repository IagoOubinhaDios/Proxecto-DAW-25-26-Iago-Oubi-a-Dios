<?php
namespace controller;

use core\Request;
use core\Response;
use model\EnfermedadModel;
use model\vo\EnfermedadVo;

class EnfermedadController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    // public function index()
    // {
    //     try {
    //         $enfermedades = EnfermedadModel::getFilter();
    //         Response::json(array_map(fn($e) => $e->toArray(), $enfermedades), 200);
    //     } catch (\Throwable $th) {
    //         error_log("EnfermedadController->index() " . $th->getMessage());
    //         Response::serverError();
    //     }
    // }

    public function index()
    {
        try {

            $filters = [
                'nombre' => $_GET['nombre'] ?? null,
                'tratamiento' => $_GET['tratamiento'] ?? null,
                'contagiosa' => $_GET['contagiosa'] ?? null
            ];

            $enfermedades = EnfermedadModel::getFilter($filters);

            if ($enfermedades !== null) {
                $this->vista->showView("lista_enfermedades", $enfermedades);
            } else {
                $this->vista->showView("error_lista");
            }

        } catch (\Throwable $th) {

            error_log("EnfermedadController->index() " . $th->getMessage());
        }
    }

    public function addEnfermedad()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $nombre = trim($_POST['nombre'] ?? '');
            $descripcion = trim($_POST['descripcion'] ?? '');
            $tratamiento = trim($_POST['tratamiento'] ?? '');
            $contagiosa = isset($_POST['contagiosa']) ? (int) $_POST['contagiosa'] : null;

            if ($nombre === '') {
                $errores[] = 'Nombre vacío';
            }

            if ($contagiosa === null || ($contagiosa !== 0 && $contagiosa !== 1)) {
                $errores[] = 'Valor de contagiosidad inválido';
            }

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_enfermedad", $errores);
                return;
            }

            $enfermedad = new EnfermedadVo(
                null,
                $nombre,
                $descripcion,
                $tratamiento,
                $contagiosa
            );

            if (!EnfermedadModel::add($enfermedad)) {
                $this->vista->showView("error_add");
            } else {
                $this->vista->showView("add_ok", ["Enfermedad"]);
            }

        } else {
            $this->vista->showView("formulario_add_enfermedad", []);
        }
    }

    public function store()
    {
        try {
            $this->request->validate(['nombre' => 'required|string']);
            $enfermedad = EnfermedadModel::add(EnfermedadVo::fromArray($this->request->body()));
            Response::json($enfermedad->toArray(), 201);
        } catch (\Throwable $th) {
            error_log("EnfermedadController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function deleteEnfermedad()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de enfermedad inválido"]
            );
            return;
        }

        if (!EnfermedadModel::delete((int) $id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la enfermedad"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Enfermedad"]
            );
        }
    }
}