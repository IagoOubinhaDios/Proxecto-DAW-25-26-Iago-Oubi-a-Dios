<?php
namespace controller;

use core\Request;
use core\Response;
use model\AnimalEnfermedadModel;
use model\EnfermedadModel;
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

    public function index()
    {
        try {

            $idAnimal =
                $_GET['id_animal'] ?? null;

            if (!isset($idAnimal)) {

                $this->vista->showView(
                    'error_lista'
                );

                return;
            }

            $registros =
                AnimalEnfermedadModel::getByAnimal(
                    (int) $idAnimal
                );

            $this->vista->showView(
                'lista_enfermedades_animal',
                ['enfermedades' => $registros, 'id_animal' => $idAnimal]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->index() "
                . $th->getMessage()
            );

            $this->vista->showView(
                'error_lista'
            );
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

    public function add()
    {
        $errores = [];

        /*
        |--------------------------------------------------------------------------
        | GET
        |--------------------------------------------------------------------------
        */

        $id_animal = (int) ($_GET['id_animal'] ?? 0);

        if ($id_animal <= 0) {

            $this->vista->showView("error_add");

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | ENFERMEDADES DISPONIBLES
        |--------------------------------------------------------------------------
        */

        $enfermedadesAnimal =
            AnimalEnfermedadModel::getByAnimal(
                $id_animal
            );

        // IDs que YA tiene el animal
        $idsEnfermedadesAnimal = array_map(
            fn($ae) => $ae->getIdEnfermedad(),
            $enfermedadesAnimal
        );

        // Todas las enfermedades
        $todasEnfermedades = EnfermedadModel::getFilter();

        // Solo las que NO tiene
        $enfermedadesDisponibles = array_filter(
            $todasEnfermedades,
            fn($enfermedad) =>
            !in_array(
                $enfermedad->getIdEnfermedad(),
                $idsEnfermedadesAnimal
            )
        );

        /*
        |--------------------------------------------------------------------------
        | POST
        |--------------------------------------------------------------------------
        */

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $id_enfermedad =
                trim($_POST['id_enfermedad'] ?? '');

            $fecha_diagnostico =
                trim($_POST['fecha_diagnostico'] ?? '');

            $estado =
                trim($_POST['estado'] ?? '');

            $observaciones =
                trim($_POST['observaciones'] ?? '');

            /*
            |--------------------------------------------------------------------------
            | VALIDACIONES
            |--------------------------------------------------------------------------
            */

            if (
                $id_enfermedad === '' ||
                !is_numeric($id_enfermedad)
            ) {

                $errores[] =
                    'Enfermedad inválida';
            }

            if ($estado === '') {

                $errores[] =
                    'Estado vacío';
            }

            if (!empty($errores)) {

                $this->vista->showView(
                    "formulario_add_animal_enfermedad",
                    [
                        'errores' => $errores,
                        'enfermedades' =>
                            $enfermedadesDisponibles
                    ]
                );

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | VO
            |--------------------------------------------------------------------------
            */

            $animalEnfermedad =
                new AnimalEnfermedadVo(

                    $id_animal,

                    (int) $id_enfermedad,

                    $fecha_diagnostico !== ''
                    ? $fecha_diagnostico
                    : date('Y-m-d'),

                    $estado,

                    $observaciones
                );

            /*
            |--------------------------------------------------------------------------
            | INSERT
            |--------------------------------------------------------------------------
            */

            if (
                !AnimalEnfermedadModel::add(
                    $animalEnfermedad
                )
            ) {

                $this->vista->showView(
                    "error_add"
                );

            } else {

                header(
                    "Location: index.php?controller=AnimalEnfermedadController&action=index&id_animal="
                    . $id_animal
                );

                exit();
            }

        } else {

            $this->vista->showView(
                "formulario_add_animal_enfermedad",
                [
                    'enfermedades' =>
                        $enfermedadesDisponibles
                ]
            );
        }
    }

    public function delete()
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