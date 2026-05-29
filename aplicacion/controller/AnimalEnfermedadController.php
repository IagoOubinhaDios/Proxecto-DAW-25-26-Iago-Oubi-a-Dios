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

    public function index(int $idAnimal)
    {
        try {

            $registros =
                AnimalEnfermedadModel::getByAnimal(
                    $idAnimal
                );

            $this->vista->showView(
                'lista_enfermedades_animal',
                [
                    'enfermedades' => $registros,
                    'id_animal' => $idAnimal
                ]
            );

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->index() "
                . $th->getMessage()
            );

            $this->vista->showView('error_lista');
        }
    }

    public function store(int $idAnimal)
    {
        $errores = [];

        $id_enfermedad = trim($_POST['id_enfermedad'] ?? '');
        $estado = trim($_POST['estado'] ?? '');
        $observaciones = trim($_POST['observaciones'] ?? '');

        if ($id_enfermedad === '' || !is_numeric($id_enfermedad)) {
            $errores[] = 'Enfermedad inválida';
        }

        if ($estado === '') {
            $errores[] = 'Estado obligatorio';
        }

        if (!empty($errores)) {

            $enfermedades =
                EnfermedadModel::getFilter();

            $this->vista->showView(
                'formulario_add_animal_enfermedad',
                [
                    'errores' => $errores,
                    'enfermedades' => $enfermedades
                ]
            );

            return;
        }

        $vo = new AnimalEnfermedadVo(
            $idAnimal,
            (int) $id_enfermedad,
            date('Y-m-d'),
            $estado,
            $observaciones
        );

        if (!AnimalEnfermedadModel::add($vo)) {

            $this->vista->showView(
                'error_add',
                ['No se pudo añadir la enfermedad']
            );

            return;
        }

        header('Location: /animales/' . $idAnimal . '/enfermedades');
        exit();
    }

    public function add(int $id_animal)
    {
        $errores = [];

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

        $idsEnfermedadesAnimal = array_map(
            fn($ae) => $ae->getIdEnfermedad(),
            $enfermedadesAnimal
        );

        $todasEnfermedades = EnfermedadModel::getFilter();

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
                        'enfermedades' => $enfermedadesDisponibles,
                        'id_animal' => $id_animal
                    ]
                );

                return;
            }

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
                    "Location: /animales/$id_animal/enfermedades"
                );

                exit();
            }

        } else {

            $this->vista->showView(
                "formulario_add_animal_enfermedad",
                [
                    'enfermedades' =>
                        $enfermedadesDisponibles,

                    'id_animal' =>
                        $id_animal
                ]
            );
        }
    }

    public function destroy(
        int $idAnimal,
        int $idEnfermedad
    ) {
        try {

            if (
                !AnimalEnfermedadModel::delete(
                    $idAnimal,
                    $idEnfermedad
                )
            ) {

                $this->vista->showView(
                    "error_delete",
                    ["No se pudo eliminar la enfermedad"]
                );

                return;
            }

            header(
                "Location: /animales/"
                . $idAnimal
                . "/enfermedades"
            );

            exit();

        } catch (\Throwable $th) {

            error_log(
                "AnimalEnfermedadController->destroy() "
                . $th->getMessage()
            );

            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar la enfermedad"]
            );
        }
    }
}