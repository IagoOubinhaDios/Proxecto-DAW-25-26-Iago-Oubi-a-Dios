<?php
namespace controller;

use core\Request;
use core\Response;
use model\HistorialEstadoModel;
use model\vo\HistorialEstadoVo;

class HistorialEstadoController extends Controller
{

    private Request $request;

    public function __construct() {
        parent::__construct();
        $this->request = new Request();
    }

    public function show_animal(int $idAnimal) {
        try {
            $historial = HistorialEstadoModel::getByAnimal($idAnimal);
            Response::json(array_map(fn($h) => $h->toArray(), $historial), 200);
        } catch (\Throwable $th) {
            error_log("HistorialEstadoController->show_animal() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function listarHistorialEstado() {
        try {
            $idAnimal = $_GET['id_animal'] ?? null;
            if (isset($idAnimal)) {
                $registros = HistorialEstadoModel::getByAnimal($idAnimal);
                if (isset($registros)) {
                    $this->vista->showView('lista_historial_animal', $registros);
                } else {
                    $this->vista->showView('error_lista');
                }
            } else {
                $this->vista->showView('error_lista');
            }
        } catch (\Throwable $th) {
            error_log("HistorialEstadoController->listarHistorialEstado() " . $th->getMessage());
            // Response::serverError();
        }
    }

    public function addHistorialEstado()
    {
        $errores = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {

            $estado = trim($_POST['estado'] ?? '');
            $fecha_cambio = trim($_POST['fecha_cambio'] ?? '');
            $id_animal = trim($_POST['id_animal'] ?? '');

            if ($estado === '') {
                $errores[] = 'Estado vacío';
            }

            if ($fecha_cambio === '') {
                $errores[] = 'Fecha cambio vacía';
            }

            if ($id_animal === '' || !is_numeric($id_animal)) {
                $errores[] = 'ID animal inválido';
            }

            // Añadir hora automática
            if ($fecha_cambio !== '') {
                $fecha_cambio .= ' 00:00:00';
            }

            if (!empty($errores)) {
                $this->vista->showView("formulario_add_historial_estado", $errores);
                return;
            }

            $historial = new HistorialEstadoVo(
                null,
                $estado,
                $fecha_cambio,
                $id_animal
            );

            if (!HistorialEstadoModel::add($historial)) {

                $this->vista->showView("error_add");

            } else {

                $this->vista->showView("add_ok", ["Historial de estado"]);
            }

        } else {

            $this->vista->showView("formulario_add_historial_estado");
        }
    }

    public function deleteHistorialEstado()
    {
        $id = $_GET['id'] ?? null;

        if ($id === null || !is_numeric($id)) {
            $this->vista->showView(
                "error_delete",
                ["ID de historial inválido"]
            );
            return;
        }

        if (!HistorialEstadoModel::delete((int)$id)) {
            $this->vista->showView(
                "error_delete",
                ["No se pudo eliminar el historial"]
            );
        } else {
            $this->vista->showView(
                "delete_ok",
                ["Historial"]
            );
        }
    }
}