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
                header("Location: /enfermedades");
                exit();
            }

        } else {
            $this->vista->showView("formulario_add_enfermedad", []);
        }
    }

    public function store()
    {
        $errores = [];

        $nombre = trim($_POST['nombre'] ?? '');
        $descripcion = trim($_POST['descripcion'] ?? '');
        $tratamiento = trim($_POST['tratamiento'] ?? '');
        $contagiosa = isset($_POST['contagiosa'])
            ? (int) $_POST['contagiosa']
            : null;

        if ($nombre === '') {
            $errores[] = 'Nombre obligatorio';
        }

        if ($contagiosa !== 0 && $contagiosa !== 1) {
            $errores[] = 'Contagiosa inválida';
        }

        if (!empty($errores)) {
            $this->vista->showView(
                'formulario_add_enfermedad',
                $errores
            );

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

            $this->vista->showView(
                'error_add',
                ['No se pudo añadir la enfermedad']
            );

            return;
        }

        header('Location: /enfermedades');
        exit();
    }

    public function show(int $id)
    {
        $enfermedad = EnfermedadModel::getById($id);

        if (!$enfermedad) {
            $this->vista->showView("error_show");
            return;
        }

        $this->vista->showView(
            "enfermedad",
            ['enfermedad' => $enfermedad]
        );
    }

    public function update(int $id)
    {
        try {

            $enfermedad = EnfermedadModel::getById($id);

            if (!$enfermedad) {
                $this->vista->showView("error_update");
                return;
            }

            $data = $_POST;

            $nombre = trim($data['nombre'] ?? '');
            $descripcion = trim($data['descripcion'] ?? '');
            $tratamiento = trim($data['tratamiento'] ?? '');
            $contagiosa = (int) ($data['contagiosa'] ?? 0);

            if ($nombre === '' || $descripcion === '') {
                $this->vista->showView("error_update");
                return;
            }

            $enfermedad->setNombre($nombre);
            $enfermedad->setDescripcion($descripcion);
            $enfermedad->setTratamiento($tratamiento);
            $enfermedad->setContagiosa($contagiosa);

            if (!EnfermedadModel::update($enfermedad)) {
                $this->vista->showView("error_update");
                return;
            }

            header("Location: /enfermedades/" . $id);
            exit();

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->update() "
                . $th->getMessage()
            );

            $this->vista->showView("error_update");
        }
    }

    public function destroy(int $id)
    {
        try {

            if (!EnfermedadModel::delete($id)) {

                $this->vista->showView(
                    "error_delete",
                    ["No se pudo eliminar la enfermedad"]
                );

                return;
            }

            header("Location: /enfermedades");
            exit();

        } catch (\Throwable $th) {

            error_log(
                "EnfermedadController->destroy() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la enfermedad"]
            );
        }
    }
}