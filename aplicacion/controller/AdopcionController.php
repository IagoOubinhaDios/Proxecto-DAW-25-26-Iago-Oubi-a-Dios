<?php

namespace controller;

use core\Request;
use core\Response;
use model\AdopcionModel;
use model\AnimalModel;
use model\EstadosAdopcionModel;
use model\RefugioModel;
use model\UsuarioModel;
use model\vo\AdopcionVo;

class AdopcionController extends Controller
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
                'id_usuario' => $_GET['id_usuario'] ?? null,
                'id_animal' => $_GET['id_animal'] ?? null,
                'id_refugio' => $_GET['id_refugio'] ?? null,
                'id_estado' => $_GET['id_estado'] ?? null
            ];

            $adopciones = AdopcionModel::getFilter($filters);

            $this->vista->showView(
                "lista_adopciones",
                ['adopciones' => $adopciones]
            );

        } catch (\Throwable $th) {

            error_log("AdopcionController->index() " . $th->getMessage());

            $this->vista->showView("error_lista");
        }
    }

    public function listarAdopcionesAnimal(int $idAnimal)
    {
        try {

            $adopciones = AdopcionModel::getByIdAnimal($idAnimal);

            $this->vista->showView(
                "lista_adopciones",
                ['adopciones' => $adopciones]
            );

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->listarAdopcionesAnimal() " .
                $th->getMessage()
            );

            $this->vista->showView("error_lista");
        }
    }

    public function listarAdopcionesRefugio(int $idRefugio)
    {
        try {

            $adopciones = AdopcionModel::getByIdRefugio($idRefugio);

            $this->vista->showView(
                "lista_adopciones",
                ['adopciones' => $adopciones]
            );

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->listarAdopcionesRefugio() " .
                $th->getMessage()
            );

            $this->vista->showView("error_lista");
        }
    }

    public function show(int $id)
    {
        try {

            $adopcion = AdopcionModel::getById($id);

            if ($adopcion === null) {
                $this->vista->showView("error_lista");
                return;
            }

            $animal = AnimalModel::getById(
                $adopcion->getIdAnimal()
            );

            $refugio = RefugioModel::getById(
                $adopcion->getIdRefugio()
            );

            $usuario = UsuarioModel::getById(
                $adopcion->getIdUsuario()
            );

            $estado = EstadosAdopcionModel::getById(
                $adopcion->getIdEstado()
            );

            $this->vista->showView("adopcion", [
                'adopcion' => $adopcion,
                'animal' => $animal,
                'refugio' => $refugio,
                'usuario' => $usuario,
                'estado' => $estado
            ]);

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->show() " .
                $th->getMessage()
            );

            $this->vista->showView(
                "error_lista",
                [$th->getMessage()]
            );
        }
    }

    public function create(int $idAnimal)
    {
        try {

            $animal = AnimalModel::getById($idAnimal);

            if (!$animal) {
                $this->vista->showView(
                    "error",
                    ["Animal no válido"]
                );

                return;
            }

            $this->vista->showView(
                "formulario_add_adopcion",
                ['animal' => $animal]
            );

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->create() " .
                $th->getMessage()
            );

            $this->vista->showView("error_lista");
        }
    }

    public function store()
    {
        try {

            $id_usuario = $_SESSION['usuario']['id'];

            $animal = AnimalModel::getById(
                (int) $_POST['id_animal']
            );

            $adopcion = new AdopcionVo(
                null,
                1,
                trim($_POST['mensaje']),
                trim($_POST['nombre']),
                trim($_POST['apellidos']),
                trim($_POST['email']),
                trim($_POST['telefono']),
                trim($_POST['direccion']),
                trim($_POST['codigo_postal']),
                $_POST['fecha'],
                $id_usuario,
                (int) $_POST['id_animal'],
                $animal->getIdRefugio()
            );

            AdopcionModel::add($adopcion);

            header(
                "Location: /animales/" .
                $animal->getIdAnimal()
            );

            exit;

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->store() " .
                $th->getMessage()
            );

            $this->vista->showView("error_add");
        }
    }

    public function update(int $id, int $id_estado)
    {
        try {

            $adopcion = AdopcionModel::getById($id);

            if (!$adopcion) {

                $this->vista->showView(
                    "error_update",
                    ["La adopción no existe"]
                );

                return;
            }

            $ok = AdopcionModel::updateEstado(
                $id,
                $id_estado
            );

            if (!$ok) {

                $this->vista->showView(
                    "error_update",
                    ["No se pudo actualizar"]
                );

                return;
            }

            if ($id_estado == 2) {

                AnimalModel::updateEstado(
                    $adopcion->getIdAnimal(),
                    3
                );
            } 
            
            if ($id_estado == 4) {
                AnimalModel::updateEstado(
                    $adopcion->getIdAnimal(),
                    1
                );
            }

            header("Location: /adopciones/$id");

            exit;

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->update() " .
                $th->getMessage()
            );

            $this->vista->showView("error_update");
        }
    }

    public function delete(int $id)
    {
        try {

            $adopcion = AdopcionModel::getById($id);

            if (!$adopcion) {

                $this->vista->showView(
                    "error_delete",
                    ["La adopción no existe"]
                );

                return;
            }

            AdopcionModel::delete($id);

            header(
                "Location: /refugios/" .
                $adopcion->getIdRefugio() .
                "/adopciones"
            );

            exit;

        } catch (\Throwable $th) {

            error_log(
                "AdopcionController->delete() " .
                $th->getMessage()
            );

            $this->vista->showView("error_delete");
        }
    }
}