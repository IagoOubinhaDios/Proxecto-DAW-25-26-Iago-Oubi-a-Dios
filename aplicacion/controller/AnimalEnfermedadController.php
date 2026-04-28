<?php
namespace controller;

use core\Request;
use core\Response;
use model\AnimalEnfermedadModel;
use model\vo\AnimalEnfermedadVo;

class AnimalEnfermedadController extends Controller
{
    private Request $request;

    public function __construct() {
        parent::__construct();
        $this->request = new Request();
    }

    public function show_animal(int $idAnimal) {
        try {
            $registros = AnimalEnfermedadModel::getByAnimal($idAnimal);
            Response::json(array_map(fn($r) => $r->toArray(), $registros), 200);
        } catch (\Throwable $th) {
            error_log("AnimalEnfermedadController->show_animal() " . $th->getMessage());
            Response::serverError();
        }
    }

    public function store(int $idAnimal) {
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
}