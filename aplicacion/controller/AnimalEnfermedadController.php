<?php
namespace controller;

use core\Request;
use core\Response;
use model\AnimalEnfermedadModel;
use model\vo\AnimalEnfermedadVo;

class AnimalEnfermedadController extends Controller
{
    private Request $request;

    public function __construct()
    {
        parent::__construct();
        $this->request = new Request();
    }

    public function show_animal(int $idAnimal)
    {
        try {
            $registros = AnimalEnfermedadModel::getByAnimal($idAnimal);
            Response::json(array_map(fn($r) => $r->toArray(), $registros), 200);
        } catch (\Throwable $th) {
            error_log("AnimalEnfermedadController->show_animal() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function listarEnfermedades()
    {
        try {
            $idAnimal = $_GET['id_animal'] ?? null;
            if (isset($idAnimal)) {
                $registros = AnimalEnfermedadModel::getByAnimal($idAnimal);
                if (isset($registros)) {
                    $this->vista->showView('lista_enfermedades_animal', $registros);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("AnimalEnfermedadController->listarEnfermedades() " . $th->getMessage());
            // Response::serverError();
        }
    }

    public function store(int $idAnimal)
    {
        try {
            $this->request->validate([
                'id_enfermedad' => 'required|numeric',
                'estado' => 'required|string'
            ]);

            $data = $this->request->body();
            $data['id_animal'] = $idAnimal;

            $vo = AnimalEnfermedadVo::fromArray($data);
            $registro = AnimalEnfermedadModel::add($vo);

            if ($registro) {
                Response::json($registro->toArray(), 201);
            } else {
                Response::json(['error' => 'No se pudo registrar la enfermedad'], 400);
            }

        } catch (\Throwable $th) {
            error_log("AnimalEnfermedadController->store() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function addAnimalEnfermedad()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id_animal = trim($_POST['id_animal'] ?? '');
            $id_enfermedad = trim($_POST['id_enfermedad'] ?? '');
            $fecha_diagnostico = trim($_POST['fecha_diagnostico'] ?? '');
            $estado = trim($_POST['estado'] ?? '');
            $observaciones = trim($_POST['observaciones'] ?? '');

            if ($id_animal === '' || !is_numeric($id_animal)) {
                $errores[] = 'ID animal inválido';
            }

            if ($id_enfermedad === '' || !is_numeric($id_enfermedad)) {
                $errores[] = 'ID enfermedad inválido';
            }

            if ($estado === '') {
                $errores[] = 'Estado vacío';
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario_add_animal_enfermedad",
                    $errores
                );

                return;
            }

            $animalEnfermedad = new AnimalEnfermedadVo(
                (int) $id_animal,
                (int) $id_enfermedad,
                $fecha_diagnostico !== '' ? $fecha_diagnostico : null,
                $estado,
                $observaciones
            );

            if (!AnimalEnfermedadModel::add($animalEnfermedad)) {

                $this->vista->showView("error_add");

            } else {

                $this->vista->showView(
                    "add_ok",
                    ["Enfermedad del animal"]
                );
            }

        } else {

            $this->vista->showView(
                "formulario_add_animal_enfermedad"
            );
        }
    }

    public function deleteAnimalEnfermedad()
    {
        $id_animal = $_GET['id_animal'] ?? null;
        $id_enfermedad = $_GET['id_enfermedad'] ?? null;

        if (($id_animal === null || !is_numeric($id_animal)) || ($id_enfermedad === null || !is_numeric($id_enfermedad))) {
            $this->vista->showView(
                "error_delete",
                ["ID del animal o de la enfermedad inválidos"]
            );
            return;
        }

        if (!AnimalEnfermedadModel::delete((int) $id_animal, (int) $id_enfermedad)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la enfermedad padecida por el animal"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Enfermedad del animal"]
            );
        }
    }
}