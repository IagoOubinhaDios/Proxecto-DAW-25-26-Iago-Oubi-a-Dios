<?php
namespace controller;

use core\Request;
use core\Response;
use model\HistorialEstadoModel;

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
}