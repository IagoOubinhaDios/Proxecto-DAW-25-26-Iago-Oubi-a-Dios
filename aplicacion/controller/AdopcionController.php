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

    public function index() {
        try {
            $adopciones = AdopcionModel::getFilter();
            Response::json(array_map(fn($a) => $a->toArray(), $adopciones), 200);
        } catch (\Throwable $th) {
            error_log("AdopcionController->index() " . $th->getMessage());
            Response::serverError();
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
}